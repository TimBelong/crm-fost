<?php

namespace App\Livewire\Forms;

use App\Helpers\Token;
use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Models\Files;
use App\Models\Suppliers;
use App\Models\WageRates;
use App\Repositories\FilesRepository;
use App\Repositories\WageRatesRepository;
use App\Services\EmployeesService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Form;
use Throwable;

class EmployeeForm extends Form
{
    public ?Employees $employee = null;
    /**
     * @var Departments[]|Collection|null
     */
    protected array|Collection|null $departments = null;
    /**
     * @var Companies[]|Collection|null
     */
    protected array|Collection|null $companies = null;
    /**
     * @var Suppliers[]|Collection|null
     */
    protected array|Collection|null $suppliers = null;
    protected ?Files $residencePermitFile = null;
    protected ?Files $employeeIdDocFile = null;
    /**
     * @var array|Collection|Files[]|null
     */
    protected array|Collection|null $attachments = null;
    public ?string $first_name = null;
    public ?string $last_name = null;
    public ?string $position = null;
    public ?string $email = null;
    public ?string $phone = null;
    public ?string $id_document = null;
    public ?string $id_doc_valid_date = null;
    public ?int $residence_permit = null;
    public ?string $rest_permit_valid_date = null;
    public ?array $departments_id = null;
    public ?array $companies_id = null;
    public ?array $suppliers_id = null;
    public ?array $roles = ['employee'];
    public ?bool $send_welcome_mail = null;
    public ?string $contract_valid_from = null;
    public ?string $contract_valid_until = null;
    public ?int $is_fixed_term_contract = null;
    public ?int $overtime_rate = null;
    public ?int $day_shift_rate = null;
    public ?int $night_shift_rate = null;
    public ?bool $is_driver = false;
    public ?string $driver_license_expiry_date = null;
    public ?string $license_driver_number = null;

    public function setEmployee(Employees $employee): void
    {
        $this->employee = $employee;

        $this->first_name = $employee->getFirstName();
        $this->last_name = $employee->getLastName();
        $this->position = $employee->getPosition();
        $this->email = $employee->getEmail();
        $this->phone = $employee->getPhone();
        $this->id_document = $employee->getIdDocument();
        $this->id_doc_valid_date = $employee->getIdDocValidDate();
        $this->residence_permit = $employee->getResidencePermit();
        $this->rest_permit_valid_date = $employee->getRestPermitValidDate();
        $this->contract_valid_from = $employee->getContractValidFrom();
        $this->contract_valid_until = $employee->getContractValidUntil();
        $this->overtime_rate = $employee->getOvertimeRate();
        $this->day_shift_rate = $employee->getDayShiftRate();
        $this->night_shift_rate = $employee->getNightShiftRate();
        $this->is_driver = $employee->getIsDriver();
        $this->driver_license_expiry_date = $employee->getDriverLicenseExpiryDate()?->format('Y-m-d');
        $this->license_driver_number = $employee->getLicenseDriverNumber();
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'position' => 'nullable|string',
            'email' => [
                'nullable',
                'string',
                'email',
                'unique:employees,email' . ($this->employee ? ',' . $this->employee->id : ''),
            ],
            'phone' => 'nullable|string',
            'id_document' => 'nullable|string',
            'id_doc_valid_date' => 'nullable|date',
            'residence_permit' => 'nullable|integer',
            'rest_permit_valid_date' => 'nullable|date',
            'departments_id' => 'nullable|array',
            'companies_id' => 'nullable|array',
            'suppliers_id' => 'nullable|array',
            'roles' => 'nullable|array',
            'contract_valid_from' => 'nullable|date|required_if:is_fixed_term_contract,1',
            'contract_valid_until' => 'nullable|date|required_if:is_fixed_term_contract,1',
            'is_fixed_term_contract' => 'nullable|integer',
            'send_welcome_mail' => 'nullable|boolean',
            'overtime_rate' => 'nullable|integer|exists:wage_rates,id',
            'day_shift_rate' => 'nullable|integer|exists:wage_rates,id',
            'night_shift_rate' => 'nullable|integer|exists:wage_rates,id',
            'is_driver' => 'nullable|boolean',
            'driver_license_expiry_date' => 'nullable|date|required_if:is_driver,true',
            'license_driver_number' => 'nullable|string|required_if:is_driver,true',
        ];
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */

    /**
     * @return array|null
     */
    public function getCompaniesId(): ?array
    {
        return $this->companies_id;
    }

    /**
     * @param array|null $companies_id
     *
     * @return EmployeeForm
     */
    public function setCompaniesId(?array $companies_id): EmployeeForm
    {
        $this->companies_id = $companies_id;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */

    /**
     * @return array|null
     */
    public function getDepartmentsId(): ?array
    {
        return $this->departments_id;
    }

    /**
     * @param array|null $departments_id
     *
     * @return EmployeeForm
     */
    public function setDepartmentsId(?array $departments_id): EmployeeForm
    {
        $this->departments_id = $departments_id;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getRoles(): ?array
    {
        return $this->roles;
    }

    /**
     * @param array|null $roles
     *
     * @return EmployeeForm
     */
    public function setRoles(?array $roles): EmployeeForm
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getCompanies(): array|Collection|null
    {
        return $this->companies;
    }

    /**
     * @param array|Collection|null $companies
     *
     * @return EmployeeForm
     */
    public function setCompanies(array|Collection|null $companies): EmployeeForm
    {
        $this->companies = $companies;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getDepartments(): array|Collection|null
    {
        return $this->departments;
    }

    /**
     * @param array|Collection|null $departments
     *
     * @return EmployeeForm
     */
    public function setDepartments(array|Collection|null $departments): EmployeeForm
    {
        $this->departments = $departments;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getSuppliersId(): ?array
    {
        return $this->suppliers_id;
    }

    /**
     * @param array|null $suppliers_id
     *
     * @return EmployeeForm
     */
    public function setSuppliersId(?array $suppliers_id): EmployeeForm
    {
        $this->suppliers_id = $suppliers_id;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getSendWelcomeMail(): ?bool
    {
        return $this->send_welcome_mail;
    }

    /**
     * @param bool|null $send_welcome_mail
     *
     * @return EmployeeForm
     */
    public function setSendWelcomeMail(?bool $send_welcome_mail): EmployeeForm
    {
        $this->send_welcome_mail = $send_welcome_mail;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDocValidDate(): ?string
    {
        return $this->id_doc_valid_date;
    }

    /**
     * @param string|null $id_doc_valid_date
     *
     * @return EmployeeForm
     */
    public function setDocValidDate(?string $id_doc_valid_date): EmployeeForm
    {
        $this->id_doc_valid_date = $id_doc_valid_date;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getResValidDate(): ?string
    {
        return $this->rest_permit_valid_date;
    }

    /**
     * @param string|null $rest_permit_valid_date
     *
     * @return EmployeeForm
     */
    public function setResValidDate(?string $rest_permit_valid_date): EmployeeForm
    {
        $this->rest_permit_valid_date = $rest_permit_valid_date;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getResidencePermit(): ?int
    {
        return $this->residence_permit;
    }

    /**
     * @param int|null $residence_permit
     *
     * @return EmployeeForm
     */
    public function setResidencePermit(?int $residence_permit): EmployeeForm
    {
        $this->residence_permit = $residence_permit;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string|null $first_name
     *
     * @return EmployeeForm
     */
    public function setFirstName(?string $first_name): EmployeeForm
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string|null $last_name
     *
     * @return EmployeeForm
     */
    public function setLastName(?string $last_name): EmployeeForm
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPosition(): ?string
    {
        return $this->position;
    }

    /**
     * @param string|null $position
     *
     * @return EmployeeForm
     */
    public function setPosition(?string $position): EmployeeForm
    {
        $this->position = $position;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param string|null $email
     *
     * @return EmployeeForm
     */
    public function setEmail(?string $email): EmployeeForm
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPhone(): ?string
    {
        return $this->phone;
    }

    /**
     * @param string|null $phone
     *
     * @return EmployeeForm
     */
    public function setPhone(?string $phone): EmployeeForm
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getIdDocument(): ?string
    {
        return $this->id_document;
    }

    /**
     * @param string|null $id_document
     *
     * @return EmployeeForm
     */
    public function setIdDocument(?string $id_document): EmployeeForm
    {
        $this->id_document = $id_document;

        return $this;
    }

    /**
     * @return Files|null
     */
    public function getResidencePermitFile(): ?Files
    {
        return $this->residencePermitFile;
    }

    /**
     * @param Files|null $residencePermitFile
     *
     * @return EmployeeForm
     */
    public function setResidencePermitFile(?Files $residencePermitFile): EmployeeForm
    {
        $this->residencePermitFile = $residencePermitFile;

        return $this;
    }

    /**
     * @return Files|null
     */
    public function getEmployeeIdDocFile(): ?Files
    {
        return $this->employeeIdDocFile;
    }

    /**
     * @param Files|null $employeeIdDocFile
     *
     * @return EmployeeForm
     */
    public function setEmployeeIdDocFile(?Files $employeeIdDocFile): EmployeeForm
    {
        $this->employeeIdDocFile = $employeeIdDocFile;

        return $this;
    }

    /**
     * @return array|Collection|Files[]|null
     */
    public function getAttachments(): array|Collection|null
    {
        return $this->attachments;
    }

    /**
     * @param array|Collection $attachments
     *
     * @return EmployeeForm
     */
    public function setAttachments(array|Collection $attachments): EmployeeForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getContractValidFrom(): ?string
    {
        return $this->contract_valid_from;
    }

    /**
     * @param string|null $contract_valid_from
     *
     * @return EmployeeForm
     */
    public function setContractValidFrom(?string $contract_valid_from): EmployeeForm
    {
        $this->contract_valid_from = $contract_valid_from;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getContractValidUntil(): ?string
    {
        return $this->contract_valid_until;
    }

    /**
     * @param string|null $contract_valid_until
     *
     * @return EmployeeForm
     */
    public function setContractValidUntil(?string $contract_valid_until): EmployeeForm
    {
        $this->contract_valid_until = $contract_valid_until;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getIsOpenEndedContract(): ?int
    {
        return $this->is_fixed_term_contract;
    }

    /**
     * @param int|null $is_fixed_term_contract
     *
     * @return EmployeeForm
     */
    public function setIsFixedTermContract(?int $is_fixed_term_contract): EmployeeForm
    {
        $this->is_fixed_term_contract = $is_fixed_term_contract;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getOvertimeRate(): ?int
    {
        return $this->overtime_rate;
    }

    /**
     * @param int|null $overtime_rate
     *
     * @return EmployeeForm
     */
    public function setOvertimeRate(?int $overtime_rate): EmployeeForm
    {
        $this->overtime_rate = $overtime_rate;

        return $this;
    }

    public function getOvertimeRateLabel(): ?string
    {
        $wageRateRepository = app(WageRatesRepository::class);
        /** @var WageRates $wageRate */
        $wageRate = $wageRateRepository->find($this->overtime_rate);
        if ($wageRate instanceof WageRates) {
            return $wageRate->getName() . ' | ' . $wageRate->getAmount();
        }
        return null;
    }

    /**
     * @return int|null
     */
    public function getDayShiftRate(): ?int
    {
        return $this->day_shift_rate;
    }

    /**
     * @param int|null $day_shift_rate
     *
     * @return EmployeeForm
     */
    public function setDayShiftRate(?int $day_shift_rate): EmployeeForm
    {
        $this->day_shift_rate = $day_shift_rate;

        return $this;
    }

    public function getDayShiftRateLabel(): ?string
    {
        $wageRateRepository = app(WageRatesRepository::class);
        /** @var WageRates $wageRate */
        $wageRate = $wageRateRepository->find($this->day_shift_rate);
        if ($wageRate instanceof WageRates) {
            return $wageRate->getName() . ' | ' . $wageRate->getAmount();
        }
        return null;
    }

    /**
     * @return int|null
     */
    public function getNightShiftRate(): ?int
    {
        return $this->night_shift_rate;
    }

    /**
     * @param int|null $night_shift_rate
     *
     * @return EmployeeForm
     */
    public function setNightShiftRate(?int $night_shift_rate): EmployeeForm
    {
        $this->night_shift_rate = $night_shift_rate;

        return $this;
    }
    

    public function getNightShiftRateLabel(): ?string
    {
        $wageRateRepository = app(WageRatesRepository::class);
        /** @var WageRates $wageRate */
        $wageRate = $wageRateRepository->find($this->night_shift_rate);
        if ($wageRate instanceof WageRates) {
            return $wageRate->getName() . ' | ' . $wageRate->getAmount();
        }
        return null;
    }

    public function getIsDriver(): ?bool
    {
        return $this->is_driver;
    }

    public function setIsDriver(?bool $is_driver): EmployeeForm
    {
        $this->is_driver = $is_driver;
        return $this;
    }

    public function getDriverLicenseExpiryDate(): ?string
    {
        return $this->driver_license_expiry_date;
    }

    public function setDriverLicenseExpiryDate(?string $driver_license_expiry_date): EmployeeForm
    {
        $this->driver_license_expiry_date = $driver_license_expiry_date;
        return $this;
    }

    public function getLicenseDriverNumber(): ?string
    {
        return $this->license_driver_number;
    }

    public function setLicenseDriverNumber(?string $license_driver_number): EmployeeForm
    {
        $this->license_driver_number = $license_driver_number;
        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::beginTransaction();

        /** @var EmployeesService $employeesService */
        $employeesService = app(EmployeesService::class);

        // Generate email if not provided
        if (empty($this->email)) {
            $this->email = $employeesService->generateEmployeeEmail($this->getFirstName(), $this->getLastName());
        }

        try {
            $employeeParams = [
                'first_name' => $this->getFirstName(),
                'last_name' => $this->getLastName(),
                'position' => $this->getPosition(),
                'email' => $this->getEmail(),
                'phone' => $this->getPhone(),
                'id_document' => $this->getIdDocument(),
                'id_doc_valid_date' => $this->getDocValidDate(),
                'residence_permit' => $this->getResidencePermit(),
                'rest_permit_valid_date' => $this->getResValidDate(),
                'contract_valid_from' => $this->getContractValidFrom(),
                'contract_valid_until' => $this->getContractValidUntil(),
                'overtime_rate' => $this->getOvertimeRate(),
                'day_shift_rate' => $this->getDayShiftRate(),
                'night_shift_rate' => $this->getNightShiftRate(),
                'is_driver' => $this->getIsDriver(),
                'driver_license_expiry_date' => $this->getDriverLicenseExpiryDate(),
                'license_driver_number' => $this->getLicenseDriverNumber(),
                'pin' => Token::generatePin(6),
            ];

            $employeesService->create(
                $employeeParams,
                $this->getCompaniesId(),
                $this->getDepartmentsId(),
                $this->getSuppliersId(),
                $this->getSendWelcomeMail(),
                $this->getRoles(),
                $this->getResidencePermitFile(),
                $this->getEmployeeIdDocFile(),
                $this->getAttachments()
            );
        } catch (Throwable $e) {
            DB::rollBack();
            $this->reset();
            throw $e;
        }

        DB::commit();
        $this->reset();

        return true;
    }

    /**
     * @throws ValidationException|Throwable
     */
    public function update(): void
    {
        /** @var EmployeesService $employeesService */
        $employeesService = app(EmployeesService::class);

        // Generate email if not provided
        if (empty($this->email)) {
            $this->email = $employeesService->generateEmployeeEmail($this->getFirstName(), $this->getLastName());
        }

        $this->validateCompaniesOrSuppliers();
        $this->validate();

        DB::beginTransaction();

        try {
            $employeeParams = [
                'first_name' => $this->getFirstName(),
                'last_name' => $this->getLastName(),
                'position' => $this->getPosition(),
                'email' => $this->getEmail(),
                'phone' => $this->getPhone(),
                'id_document' => $this->getIdDocument(),
                'id_doc_valid_date' => $this->getDocValidDate(),
                'residence_permit' => $this->getResidencePermit(),
                'rest_permit_valid_date' => $this->getResValidDate(),
                'contract_valid_from' => $this->getContractValidFrom(),
                'contract_valid_until' => $this->getContractValidUntil(),
                'overtime_rate' => $this->getOvertimeRate(),
                'day_shift_rate' => $this->getDayShiftRate(),
                'night_shift_rate' => $this->getNightShiftRate(),
                'is_driver' => $this->getIsDriver(),
                'driver_license_expiry_date' => $this->getDriverLicenseExpiryDate(),
                'license_driver_number' => $this->getLicenseDriverNumber(),
            ];

            /** @var EmployeesService $employeesService */
            $employeesService = app(EmployeesService::class);
            $employeesService->update(
                $this->employee,
                $employeeParams,
                $this->getCompaniesId(),
                $this->getDepartmentsId(),
                $this->getSuppliersId(),
                $this->getRoles(),
                $this->getResidencePermitFile(),
                $this->getEmployeeIdDocFile(),
                $this->getAttachments()
            );
        } catch (Throwable $e) {
            DB::rollBack();
            $this->reset();
            throw $e;
        }

        DB::commit();
        $this->reset();
    }

    /**
     * @throws ValidationException
     */
    protected function validateCompaniesOrSuppliers(): void
    {
        $hasCompanies = !empty($this->companies_id);
        $hasSuppliers = !empty($this->suppliers_id);

        if ((!$hasCompanies && !$hasSuppliers) || ($hasCompanies && $hasSuppliers)) {
            throw ValidationException::withMessages(
                [
                    'companies_suppliers' => 'Please select either Companies OR Suppliers, not both.',
                ]
            );
        }
    }
}
