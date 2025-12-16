<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Helpers\Token;
use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Services\EmployeesService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeImport extends Command
{
    protected $signature = 'app:employee-import';
    protected $description = 'Import employees from CSV file';
    /**
     * CSV file path relative to storage directory
     */
    private const CSV_FILE_PATH = 'data/employee_retail.csv';
    /**
     * CSV file delimiter
     */
    private const CSV_DELIMITER = ';';
    /**
     * Maximum number of characters per CSV line
     */
    private const CSV_MAX_LINE_LENGTH = 1000;
    /**
     * Cached collections for performance optimization
     */
    private Collection $companies;
    private Collection $departments;
    /**
     * Processing counters
     */
    private int $processedCount = 0;
    private int $skippedCount = 0;
    private int $createdCount = 0;
    private int $updatedCount = 0;

    public function __construct(
        private EmployeesService $employeesService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command
     */
    public function handle(): void
    {
        try {
            $this->info('Starting employee import...');

            // Initialize cached collections
            $this->initializeCachedData();

            $filePath = storage_path(self::CSV_FILE_PATH);

            if (!file_exists($filePath)) {
                $this->error("File not found: {$filePath}");

                return;
            }

            $this->processCSVFile($filePath);
            $this->displayResults();

            $this->info('Employee import completed successfully.');
        } catch (\Exception $e) {
            $this->handleError($e);
        }
    }

    /**
     * Initialize cached collections for performance
     */
    private function initializeCachedData(): void
    {
        $this->companies = Companies::all()->keyBy('name');
        $this->departments = Departments::all()->keyBy('name');
    }

    /**
     * Process CSV file and import employees
     */
    private function processCSVFile(string $filePath): void
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new \RuntimeException('Failed to open CSV file');
        }

        // Read header row
        $header = fgetcsv($handle, self::CSV_MAX_LINE_LENGTH, self::CSV_DELIMITER);

        if ($header === false) {
            fclose($handle);
            throw new \RuntimeException('Failed to read CSV header');
        }

        $this->info('Processing employee data...');

        // Process data rows
        while (($data = fgetcsv($handle, self::CSV_MAX_LINE_LENGTH, self::CSV_DELIMITER)) !== false) {
            $this->processDataRow($header, $data);
        }

        fclose($handle);
    }

    /**
     * Process a single data row from CSV
     */
    private function processDataRow(array $header, array $data): void
    {
        if (count($data) !== count($header)) {
            $this->warn('Data row does not match header count - skipping');
            $this->skippedCount++;

            return;
        }

        $employeeData = array_combine($header, $data);

        if ($this->processEmployee($employeeData)) {
            $this->processedCount++;
        } else {
            $this->skippedCount++;
        }
    }

    /**
     * Process single employee data
     */
    private function processEmployee(array $employeeData): bool
    {
        try {
            DB::beginTransaction();

            // Parse employee name
            $nameData = $this->parseEmployeeName($employeeData['full_name'] ?? '');

            if (empty($nameData['firstName']) || empty($nameData['lastName'])) {
                $this->warn('Invalid employee name format - skipping');
                DB::rollBack();

                return false;
            }

            // Find company
            $company = $this->findCompanyByName($employeeData['company'] ?? '');
            if (!$company) {
                DB::rollBack();

                return false;
            }

            // Find department if provided
            $department = null;
            $departmentName = $employeeData['department'] ?? '';
            if (!empty($departmentName)) {
                $department = $this->findDepartmentByName($departmentName);
            }

            // Prepare employee parameters
            $employeeParams = $this->prepareEmployeeParams($nameData, $employeeData);

            // Prepare relations
            $companiesIds = [['id' => $company->getId()]];
            $departmentIds = $department ? [['id' => $department->getId()]] : null;
            $roles = ['employee']; // Default role

            // Check if employee exists
            $existingEmployee = $this->findEmployee(
                $nameData['firstName'],
                $nameData['lastName'],
                $company->getId()
            );

            if ($existingEmployee) {
                // Update existing employee
                $this->employeesService->update(
                    $existingEmployee,
                    $employeeParams,
                    $companiesIds,
                    $departmentIds,
                    null, // suppliersIds
                    $roles
                );

                $this->info("Employee {$nameData['firstName']} {$nameData['lastName']} updated successfully");
                $this->updatedCount++;
            } else {
                // Create new employee
                $this->employeesService->create(
                    $employeeParams,
                    $companiesIds,
                    $departmentIds,
                    null, // suppliersIds
                    false, // sendWelcomeMail
                    $roles
                );

                $this->info("Employee {$nameData['firstName']} {$nameData['lastName']} created successfully");
                $this->createdCount++;
            }

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Failed to process employee: " . $e->getMessage());

            return false;
        }
    }

    /**
     * Prepare employee parameters array
     */
    private function prepareEmployeeParams(array $nameData, array $employeeData): array
    {
        $email = trim($data['email'] ?? '');

        if (!empty($email)) {
            $email = strtolower($email);
        } else {
            $email = $this->employeesService->generateEmployeeEmail($nameData['firstName'], $nameData['lastName']);
        }

        $phone = $this->normalizePhoneNumber($employeeData['phone'] ?? '');
        $residencePermit = $this->parseResidencePermit($employeeData['residence_permit'] ?? '');

        return [
            'first_name' => $nameData['firstName'],
            'last_name' => $nameData['lastName'],
            'email' => $email,
            'phone' => $phone,
            'position' => $employeeData['position'] ?? '',
            'id_document' => $employeeData['id_doc'] ?? '',
            'id_doc_valid_date' => $this->parseDate($employeeData['id_doc_valid_date'] ?? null),
            'residence_permit' => $residencePermit,
            'contract_valid_from' => $this->parseDate($employeeData['contract_valid_from'] ?? null),
            'pin' => Token::generatePin(6),
        ];
    }

    /**
     * Parse employee full name into first and last name
     */
    private function parseEmployeeName(string $fullName): array
    {
        $nameParts = explode(' ', trim($fullName));

        return [
            'firstName' => $nameParts[1] ?? '',
            'lastName' => $nameParts[0] ?? '',
        ];
    }

    /**
     * Find company by name using cached collection
     */
    private function findCompanyByName(string $name): ?Companies
    {
        $company = $this->companies->get($name);

        if (!$company) {
            $this->error("Company not found: {$name}");

            return null;
        }

        return $company;
    }

    /**
     * Find department by name using cached collection
     */
    private function findDepartmentByName(string $name): ?Departments
    {
        $department = $this->departments->get($name);

        if (!$department) {
            $this->error("Department not found: {$name}");

            return null;
        }

        return $department;
    }

    /**
     * Find existing employee by name and company
     */
    private function findEmployee(string $firstName, string $lastName, int $companyId): Employees|Model|null
    {
        return Employees::query()
            ->with(['companies'])
            ->whereRaw('LOWER(first_name) = ?', [strtolower($firstName)])
            ->whereRaw('LOWER(last_name) = ?', [strtolower($lastName)])
            ->whereHas('companies', fn($q) => $q->where('companies.id', $companyId))
            ->first();
    }

    /**
     * Normalize phone number by removing non-digits
     */
    private function normalizePhoneNumber(string $phone): ?string
    {
        $cleaned = preg_replace('/\D/', '', $phone);

        return empty($cleaned) ? null : $cleaned;
    }

    /**
     * Parse residence permit status
     */
    private function parseResidencePermit(string $value): ?int
    {
        if (empty($value)) {
            return null;
        }

        return strtolower($value) === 'ano' ? 1 : 0;
    }

    /**
     * Parse date string to Carbon instance
     */
    private function parseDate(?string $date): ?Carbon
    {
        if (empty($date)) {
            return null;
        }

        try {
            return Carbon::parse($date);
        } catch (\Exception $e) {
            $this->warn("Invalid date format: {$date}");

            return null;
        }
    }

    /**
     * Display import results
     */
    private function displayResults(): void
    {
        $this->info("Import Results:");
        $this->info("- Total processed: {$this->processedCount}");
        $this->info("- Created: {$this->createdCount}");
        $this->info("- Updated: {$this->updatedCount}");
        $this->info("- Skipped: {$this->skippedCount}");
    }

    /**
     * Handle errors during import
     */
    private function handleError(\Exception $e): void
    {
        $this->error('An error occurred during import: ' . $e->getMessage());

        Log::error('Employee import error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'processed' => $this->processedCount,
            'skipped' => $this->skippedCount,
        ]);
    }
}