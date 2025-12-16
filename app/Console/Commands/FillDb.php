<?php

namespace App\Console\Commands;

use App\Enums\RunTypes;
use App\Enums\VisitTypes;
use App\Models\Cars;
use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\ClientServices;
use App\Models\Companies;
use App\Models\Contacts;
use App\Models\Employees;
use App\Models\Services;
use App\Models\Suppliers;
use App\Models\SupplierServices;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class FillDb extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fill-db {employee?}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    protected $newCounter = 0;
    protected $existsCounter = 0;

    public function cleanString(?string $text = null)
    {
        if ($text === null) {
            return null;
        }

        $utf8 = [
            '/[áàâãªä]/u' => 'a',
            '/[ÁÀÂÃÄ]/u' => 'A',
            '/[ÍÌÎÏ]/u' => 'I',
            '/[íìîï]/u' => 'i',
            '/[éèêë]/u' => 'e',
            '/[ÉÈÊË]/u' => 'E',
            '/[óòôõºö]/u' => 'o',
            '/[ÓÒÔÕÖ]/u' => 'O',
            '/[úùûü]/u' => 'u',
            '/[ÚÙÛÜ]/u' => 'U',
            '/ç/' => 'c',
            '/Ç/' => 'C',
            '/ñ/' => 'n',
            '/Ñ/' => 'N',
            '/–/' => '-', // UTF-8 hyphen to "normal" hyphen
            '/[’‘‹›‚]/u' => ' ', // Literally a single quote
            '/[“”«»„]/u' => ' ', // Double quote
            '/ /' => ' ', // nonbreaking space (equiv. to 0x160)
        ];

        return preg_replace(array_keys($utf8), array_values($utf8), $text);
    }

    public function fillSuppliers($row, $index)
    {
        if ($index > 0) {
            $name = $row[0];
            $companyCode = $row[1];
            $services = explode(';', $row[2]);
            $contactPerson = $row[3];
            $phone = $row[4];
            $mail = $row[5];

            /** @var Companies $company */
            $company = Companies::query()->where('code', '=', $companyCode)->first();

            foreach ($services as $serviceName) {
                $service = Services::query()
                    ->where('name', '=', $this->cleanString($serviceName))
                    ->where('company_id', '=', $company->getId())
                    ->first();

                if ($service instanceof Services === false) {
                    $service = new Services();
                    $service->setName($serviceName);
                    $service->setCompanyId($company->getId());
                    $service->save();
                }

                Log::info('Service ' . $serviceName . ' added to company ' . $company->getName());

                $supplier = Suppliers::query()
                    ->where('company_name', '=', $this->cleanString($name))
                    ->where('company_id', '=', $company->getId())
                    ->where('contact_person', '=', $contactPerson)
                    ->first();

                if ($supplier instanceof Suppliers === false) {
                    $supplier = new Suppliers();
                    $supplier->setCompanyName($name);
                    $supplier->setCompanyId($company->getId());
                    $supplier->setContactPerson($contactPerson);
                    $supplier->setPhone($phone);
                    $supplier->setEmail($mail);
                    $supplier->save();

                    Log::info('Supplier ' . $name . ' added to company ' . $company->getName());
                }

                $companyService = SupplierServices::query()
                    ->where('supplier_id', '=', $supplier->getId())
                    ->where('service_id', '=', $service->getId())
                    ->first();

                if ($companyService instanceof SupplierServices === false) {
                    $companyService = new SupplierServices();
                    $companyService->setSupplierId($supplier->getId());
                    $companyService->setServiceId($service->getId());
                    $companyService->save();
                }

                Log::info('Service ' . $serviceName . ' added to supplier ' . $name);
            }
        }
    }

    public function fillClientBranches($row, $index)
    {
        if ($index > 0) {
            $number = $row[0];
            $clientId = $row[1];
            $city = $row[2];
            $zip = $row[3];
            $address = $row[4];
            $provence = $row[5];
            $run = $row[6];
            $gln = $row[7];
            $ln = $row[8];
            $phone = $row[9];
            $mobile = $row[10];
            $contactPerson = $row[11];
            $email = $row[12];

            $clientBranch = ClientBranches::query()
                ->where('client_id', '=', $clientId)
                ->where('company_id', '=', 1)
                ->where('number', '=', $number)
                ->first();

            if ($clientBranch instanceof ClientBranches === false) {
                $clientBranch = new ClientBranches();
            }

            $clientBranch->setNumber($number);
            $clientBranch->setClientId($clientId);
            $clientBranch->setCompanyId(1);
            $clientBranch->setCity($city);
            $clientBranch->setZip($zip);
            $clientBranch->setAddress($address);
            $clientBranch->setProvence($provence);
            $clientBranch->setRun($run);
            $clientBranch->setGln($gln);
            $clientBranch->setLc($ln);
            $clientBranch->setPhone($phone);
            $clientBranch->setMobile($mobile);
            $clientBranch->setContactPerson($contactPerson);
            $clientBranch->setEmail($email);
            $clientBranch->save();
        }
    }

    protected function findClient(string $clientName): Model|Clients|null
    {
        $client = Clients::query()
            ->where('name', '=', $clientName)
            ->first();

        return $client;
    }

    protected function findBranch(
        int $clientId,
        ?string $name = null,
        ?string $address = null
    ): Model|ClientBranches|null {
        $branchQuery = ClientBranches::query()
            ->where('client_id', '=', $clientId);

        if ($name !== null) {
            $branchQuery->where('name', '=', $name);
        }

        if ($address !== null) {
            $branchQuery->where('address', '=', $address);
        }

        $branch = $branchQuery->first();

        return $branch;
    }

    protected function findService(string $name): Model|ClientBranches|null
    {
        $service = Services::query()
            ->where('services.name', '=', $name)
            ->first();

        return $service;
    }

    protected function findClientService(int $clientId, int $serviceId): Model|ClientServices|null
    {
        $service = ClientServices::query()
            ->where('client_id', '=', $clientId)
            ->where('service_id', '=', $serviceId)
            ->first();

        return $service;
    }

    public function fillFbClientBranches($row, $index)
    {
        if ($index > 1) {
            $clientName = $row[0] ?? null;
            $clientIc = $row[1] ?? null;
            $branchName = $row[2] ?? null;
            $branchCity = $row[3] ?? null;
            $branchZip = $row[4] ?? null;
            $branchAddress = $row[5] ?? null;
            $contactPerson = $row[7] ?? null;
            $position = $row[8] ?? null;
            $email = $row[9] ?? null;
            $phone = $row[10] ?? null;
            $services = $row[11] ?? null;

            if ($clientName == null) {
                $aaa = 1;
            }
            $client = $this->findClient($this->cleanString($clientName));

            if ($client instanceof Clients === false) {
                $client = new Clients();
                $client->setName($this->cleanString($clientName));
                $client->setCompanyId(2);
                $client->setIco($this->cleanString($clientIc));
                $client->save();
            }

            $clientBranch = $this->findBranch(
                $client->getId(),
                $this->cleanString($branchName),
                $this->cleanString($branchAddress)
            );

            if ($clientBranch instanceof ClientBranches === false) {
                $clientBranch = new ClientBranches();
            }

            $clientBranch->setName($this->cleanString($branchName));
            $clientBranch->setClientId($client->getId());
            $clientBranch->setCompanyId($client->getCompanyId());
            $clientBranch->setCity('Praha');
            $clientBranch->setZip($this->cleanString($branchZip));
            $clientBranch->setAddress($this->cleanString($branchAddress));
            $clientBranch->setProvence($this->cleanString($branchCity));
            $clientBranch->setPhone($this->cleanString($phone));
            $clientBranch->setContactPerson($this->cleanString($contactPerson));
            $clientBranch->setEmail($this->cleanString($email));
            $clientBranch->save();

            $contact = $this->findContact(
                $this->cleanString($contactPerson),
                $this->cleanString($phone),
                $this->cleanString($email)
            );

            if ($contact instanceof Contacts === false) {
                $contact = new Contacts();
                $contact->setClientBranchId($clientBranch->getId());
                $contact->setName($this->cleanString($contactPerson));
                $contact->setPhone($this->cleanString($phone));
                $contact->setEmail($this->cleanString($email));
                $contact->setPosition($this->cleanString($position));
                $contact->save();
            }

            $servicesParts = explode(',', $this->cleanString($services));

            foreach ($servicesParts as $serviceName) {
                $service = $this->findService($this->cleanString($serviceName));

                if ($service instanceof Services === false) {
                    $service = new Services();
                    $service->setName($this->cleanString($serviceName));
                    $service->setCompanyId(2);
                    $service->save();
                }

                $clientService = $this->findClientService($client->getId(), $service->getId());

                if ($clientService instanceof ClientServices === false) {
                    $clientService = new ClientServices();
                    $clientService->setClientId($client->getId());
                    $clientService->setServiceId($service->getId());
                    $clientService->save();
                }
            }
        }
    }

    protected function findContact(
        ?string $name = null,
        ?string $phone = null,
        ?string $email = null
    ): Contacts|Model|null {
        $contactQuery = Contacts::query();

        if ($name !== null) {
            $contactQuery->where('name', '=', $name);
        }

        if ($email !== null) {
            $contactQuery->where('email', '=', $email);
        }

        if ($phone !== null) {
            $contactQuery->where('phone', '=', $phone);
        }

        $contact = $contactQuery->first();

        return $contact;
    }

    protected function findBranchByNumber(string $number): ClientBranches|null|Model
    {
        $branchNumber = 'CZ' . str_pad($number, 4, '0', STR_PAD_LEFT);

        $branch = ClientBranches::query()
            ->where('number', '=', $branchNumber)
            ->first();

        return $branch;
    }

    protected function createVisit(
        string $date,
        ClientBranches $branch,
        string $visitType,
        ?Employees $employee = null
    ): VisitsSchedule|Model|null {
        $carbonDate = Carbon::parse($date);
        $now = Carbon::now();

        if ($carbonDate->lt($now)) {
            Log::info('Date is in the past: ' . $carbonDate->format('Y-m-d'));

            return null;
        }

        if ($branch->getRun() === RunTypes::BNL) {
            Log::info('Branch is BNL: ' . $branch->getLabel());

            return null;
        }

        $visit = VisitsSchedule::query()
            ->where('client_branch_id', '=', $branch->getId())
            ->where('date', '=', $carbonDate->format('Y-m-d'))
            ->where('type', '=', $visitType)
            ->first();

        if ($visit instanceof VisitsSchedule === false) {
            $this->newCounter++;
            Log::info('NEW visit: ' . $branch->getLabel() . ' ' . $carbonDate->format('Y-m-d'));

            $visit = new VisitsSchedule();

            $visit->setClientBranchId($branch->getId());
            $visit->setStatus('completed');
            $visit->setType($visitType);
            $visit->setDate($carbonDate->format('Y-m-d'));
        } else {
            $this->existsCounter++;
            Log::info(
                'Visit already exists: ' . $branch->getLabel() . ' ' . VisitTypes::getLabel($visitType) . ' '
                . Carbon::parse($date)->format('Y-m-d')
            );
        }

        if ($employee instanceof Employees) {
            $visit->setEmployeeId($employee->getId());
        }

        $visit->save();

        return $visit;
    }

    public function fillCalendar($row, $index)
    {
        if ($index > -1) {
            $branch = $this->findBranchByNumber(trim($row[0]));
            if ($branch instanceof ClientBranches) {
                $this->createVisit($row[5], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[6], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[7], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[8], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[9], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[10], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[11], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[12], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[13], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[14], $branch, VisitTypes::CUMULATIVE);
                $this->createVisit($row[15], $branch, VisitTypes::CUMULATIVE);
//                $this->createVisit($row[28], $branch, VisitTypes::CUMULATIVE);
//                $this->createVisit($row[29], $branch, VisitTypes::CUMULATIVE);
//                $this->createVisit($row[30], $branch, VisitTypes::CUMULATIVE);
            } else {
                Log::info('Branch not found: ' . $row[1]);
            }
        }
    }

    public function fillFreezeBoxVisits(Employees $employee)
    {
        $filename = storage_path('data/mrazici_boxy_052025.csv');
        $file = fopen($filename, 'r');
        while (($row = fgetcsv($file, 2200, ';')) !== false) {
            $branch = $this->findBranchByNumber(trim($row[0]));

            if ($branch instanceof ClientBranches) {
                $this->createVisit($row[8], $branch, VisitTypes::CLEANING_FREEZERS, $employee);
                $this->createVisit($row[9], $branch, VisitTypes::CLEANING_FREEZERS, $employee);
                $this->createVisit($row[10], $branch, VisitTypes::CLEANING_FREEZERS, $employee);
                $this->createVisit($row[11], $branch, VisitTypes::CLEANING_FREEZERS, $employee);
            } else {
                echo $row[0] . ' - ' . $row[1] . ' not found' . PHP_EOL;
            }
        }
    }

    public function fillCars()
    {
        $filename = storage_path('data/cars_list.csv');
        $file = fopen($filename, 'r');

        while (($row = fgetcsv($file, 1000, ';')) !== false) {
            $brand = trim($row[0]);
            $number = trim($row[1]);

            $car = Cars::query()->where('number', '=', $number)->first();

            if ($car instanceof Cars === false) {
                $car = new Cars();
                $car->brand = $brand;
                $car->number = $number;
                $car->save();

                Log::info('Car added: ' . $brand . ' ' . $number);
            } else {
                $this->error('Car already exists: ' . $brand . ' ' . $number);
            }
        }
        fclose($file);
    }

    protected function importVisits(string $path): void
    {
        $filename = storage_path($path);
        $file = fopen($filename, 'r');
        $index = 0;
        while (($row = fgetcsv($file, 5000, ';')) !== false) {
            $this->fillCalendar($row, $index);
            $index++;
        }
        fclose($file);
        Log::info('New visits: ' . $this->newCounter);
        Log::info('Existing visits: ' . $this->existsCounter);
    }

    protected function updateVisit(ClientBranches $branch, $oldDate, $newDate): void
    {
        Log::info("{$branch->getLabel()},$oldDate,$newDate - updating...");

        $oldDateCarbon = Carbon::parse($oldDate)->format('Y-m-d');
        $newDateCarbon = Carbon::parse($newDate)->format('Y-m-d');

        $visit = VisitsSchedule::query()
            ->where('client_branch_id', '=', $branch->getId())
            ->where('date', '=', $oldDateCarbon)
            ->where('type', '=', VisitTypes::CUMULATIVE)
            ->first();

        if ($visit instanceof VisitsSchedule) {
            $visit->setDate($newDateCarbon);
            $visit->save();
            Log::info('Updated: ' . $branch->getLabel() . ' ' . $oldDate . ' -> ' . $newDate);
        } else {
            Log::info('Not found: ' . $branch->getLabel() . ' ' . $oldDate);
        }
    }

    protected function updateVisits(string $path): void
    {
        $filename = storage_path($path);
        $file = fopen($filename, 'r');
        $index = 0;
        while (($row = fgetcsv($file, 5000, ';')) !== false) {
            if ($index > 0) {
                $branch = $this->findBranchByNumber(trim($row[0]));

                $oldDate = trim($row[6]);
                $newDate = trim($row[5]);
                $oldDate1 = trim($row[8]);
                $newDate1 = trim($row[7]);
                $oldDate2 = trim($row[10]);
                $newDate2 = trim($row[9]);

                $this->updateVisit($branch, $oldDate, $newDate);
                $this->updateVisit($branch, $oldDate1, $newDate1);
                $this->updateVisit($branch, $oldDate2, $newDate2);
            }
            $index++;
        }
        fclose($file);
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
//        $employeeMail = $this->argument('employee');

//        $employeeRepository = app(EmployeesRepository::class);
//        $employee = $employeeRepository->findByEmail($employeeMail);

//        $this->fillCars();
//        $this->importVisits('data/hotline_2242025.csv');
//        $this->importVisits('data/hotline_12.3.2025.csv');
//        $this->importVisits('data/hotline_20.12.2024.csv');
//        $this->updateVisits('data/HMG_BNL_17.02.2025.csv');
//        $this->fillFreezeBoxVisits($employee);

        $this->changeVisits('data/1x2hotline_062025.csv');
    }

    public function changeVisits(string $path): void
    {
        $filename = storage_path($path);
        $file = fopen($filename, 'r');
        $index = 0;
        while (($row = fgetcsv($file, 5000, ';')) !== false) {
            $branch = $this->findBranchByNumber(trim($row[1]));

            if ($branch instanceof ClientBranches) {
                $activeVisits = $branch->visits()
                    ->where('visits_schedule.type', '=', VisitTypes::CUMULATIVE)
                    ->where('date', '>', now())->get();

                $this->info('New visit for branch: ' . $branch->getLabel() . ': ');
                $this->info('Date: '
                            . (!empty($row[6]) ? Carbon::parse($row[6])->format('d.m.Y') : '') . ', '
                            . (!empty($row[7]) ? Carbon::parse($row[7])->format('d.m.Y') : '') . ', '
                            . (!empty($row[8]) ? Carbon::parse($row[8])->format('d.m.Y') : '') . ', '
                            . (!empty($row[9]) ? Carbon::parse($row[9])->format('d.m.Y') : ''));

                $this->info('Existing visits: ');

                $existingVisitsDates = '';
                foreach ($activeVisits ?? [] as $visit) {
                    $existingVisitsDates .= Carbon::parse($visit->date)->format('d.m.Y') . ', ';
                }
                $this->info($existingVisitsDates);

//                    $this->updateVisit($branch, trim($row[6]), trim($row[5]));
//                    $this->updateVisit($branch, trim($row[8]), trim($row[7]));
//                    $this->updateVisit($branch, trim($row[10]), trim($row[9]));
//                    $this->updateVisit($branch, trim($row[12]), trim($row[11]));
            } else {
//                Log::info('Branch not found: ' . trim($row[0]));
            }
        }
        fclose($file);
    }
}
