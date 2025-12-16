<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContactTypes;
use App\Enums\EmployeeRoles;
use App\Enums\NotificationTypes;
use App\Models\Employees;
use App\Models\Files;
use App\Models\User;
use App\Repositories\EmployeesRepository;
use App\Repositories\FilesRepository;
use App\Repositories\NotificationsRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EmployeesService
{
    public function __construct(
        protected EmployeesRepository $employeesRepository,
        protected NotificationsRepository $notificationRepository,
        protected FilesRepository $filesRepository
    ) {
    }

    public function create(
        array $params,
        ?array $companiesIds = null,
        ?array $departmentIds = null,
        ?array $suppliersIds = null,
        ?bool $sendWelcomeMail = false,
        ?array $roles = [],
        ?Files $residencePermitFile = null,
        ?Files $employeeIdDocFile = null,
        array|Collection|null $attachments = []
    ): ?Employees {
        $employee = $this->employeesRepository->create($params);
        $this->saveRelations(
            $employee,
            $companiesIds,
            $departmentIds,
            $suppliersIds,
            $roles,
            $residencePermitFile,
            $employeeIdDocFile,
            $attachments
        );

        $user = $this->employeesRepository->createUser($employee->getId());

        if ($sendWelcomeMail) {
            $this->notificationRepository->insert(
                type:        NotificationTypes::EMPLOYEE_CREATED,
                contactType: ContactTypes::EMAIL,
                contact:     $employee->getEmail(),
                user:        Auth::user()?->getId(),
                employeeId:  $employee->getId(),
            );
        }

        $user->assignRole('tickets');

        $this->employeesRepository->addRoles($employee, $roles);

        return $employee;
    }

    public function update(
        Employees $employee,
        array $params,
        ?array $companiesIds = null,
        ?array $departmentIds = null,
        ?array $suppliersIds = null,
        ?array $roles = null,
        ?Files $residencePermitFile = null,
        ?Files $employeeIdDocFile = null,
        array|Collection|null $attachments = []
    ): bool {
        if (empty($params['position'])) {
            $params['position'] = 'pomocný pracovník Retail';
        }

        $employee->update($params);

        $this->saveRelations(
            $employee,
            $companiesIds,
            $departmentIds,
            $suppliersIds,
            $roles,
            $residencePermitFile,
            $employeeIdDocFile,
            $attachments
        );

        $employee->save();

        if ($employee->user instanceof User === false) {
            $this->employeesRepository->createUser($employee->getId());
        } else {
            $employee->user->update(
                [
                    'email' => $employee->getEmail(),
                    'name' => $employee->getFirstName() . ' ' . $employee->getLastName(),
                ]
            );
        }

        return true;
    }

    private function saveRelations(
        Employees $employee,
        ?array $companiesIds = null,
        ?array $departmentIds = null,
        ?array $suppliersIds = null,
        ?array $roles = null,
        ?Files $residencePermitFile = null,
        ?Files $employeeIdDocFile = null,
        array|Collection|null $attachments = []
    ): void {
        if (!empty($companiesIds)) {
            $employee->companies()->sync(Arr::pluck($companiesIds, 'id'));
        }

        if (!empty($departmentIds)) {
            $employee->departments()->sync(Arr::pluck($departmentIds, 'id'));
        }

        if (!empty($suppliersIds)) {
            $employee->suppliers()->sync(Arr::pluck($suppliersIds, 'id'));
        }

        if (empty($roles)) {
            $roles = [EmployeeRoles::EMPLOYEE];
        }

        if (!is_null($roles)) {
            $this->employeesRepository->syncRoles($employee, $roles);
        }

        if ($residencePermitFile) {
            $this->filesRepository->attachFileToModel($residencePermitFile, $employee->getId(), Employees::class);
        }

        if ($employeeIdDocFile) {
            $this->filesRepository->attachFileToModel($employeeIdDocFile, $employee->getId(), Employees::class);
        }

        if (!empty($attachments)) {
            foreach ($attachments as $attachment) {
                $this->filesRepository->attachFileToModel($attachment, $employee->getId(), Employees::class);
            }
        }
    }

    /**
     * Generate email address for employee
     */
    public function generateEmployeeEmail(string $firstName, string $lastName): string
    {
        // Generate email from name
        $firstSlug = strtolower(Str::slug($firstName));
        $lastSlug = strtolower(Str::slug($lastName));
        $randomNumber = random_int(1000, 9999);

        return "{$firstSlug}.{$lastSlug}{$randomNumber}@foster24.com";
    }
}
