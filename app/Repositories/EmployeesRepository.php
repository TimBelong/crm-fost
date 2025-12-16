<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\CompanyCodes;
use App\Filters\Api\EmployeeFilters;
use App\Models\Employees;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeesRepository extends AbstractRepository
{
    /**
     * @return Employees[]|Collection
     */
    public function all(): Collection|array
    {
        return Employees::all();
    }

    public function getByPin(string $pin): Model|Collection|Employees|array|null
    {
        return Employees::query()->where('pin', '=', $pin)->first();
    }

    public function findByEmail(string $email): Model|Collection|Employees|array|null
    {
        return Employees::query()->where('email', '=', $email)->first();
    }

    public function find($id): Model|Collection|Employees|array|null
    {
        return Employees::find($id);
    }

    public function create($attributes): Model|Employees
    {
        return Employees::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Employees::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Employees::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Employees::query()
            ->select([
                         'employees.id',
                         DB::raw(
                             'IF(employees.id_document IS NOT NULL, 
                    CONCAT(employees.id_document, " | ", employees.first_name, " ", employees.last_name), 
                    CONCAT(employees.first_name, " ", employees.last_name)
                ) AS text'
                         ),
                     ])
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('employees.id_document', 'like', '%' . $term . '%')
                        ->orWhere('employees.first_name', 'like', '%' . $term . '%')
                        ->orWhere('employees.last_name', 'like', '%' . $term . '%');
                }
            })->orderBy('id', 'desc');

        return selectList($query, $page);
    }

    public function findByAuthUser(): Model|Employees|null
    {
        return Employees::query()->where('user_id', '=', Auth::user()->getId())->first();
    }

    public function addRoles(Employees $employee, array $roles): void
    {
        foreach ($roles as $role) {
            DB::table('employee_has_roles')->insert(
                [
                    'employee_id' => $employee->getId(),
                    'role' => $role,
                ]
            );
        }
    }

    public function syncRoles(Employees $employee, array $roles): void
    {
        $currentRoles = $employee->roles->pluck('role')->toArray();

        $rolesToAdd = array_diff($roles, $currentRoles);
        $rolesToRemove = array_diff($currentRoles, $roles);

        foreach ($rolesToAdd as $role) {
            $employee->roles()->create(['role' => $role]);
        }

        $employee->roles()->whereIn('role', $rolesToRemove)->delete();
    }

    public function createUser(int $employeeId): User
    {
        $employee = $this->find($employeeId);

        $user = new User();
        $user->setEmail($employee->getEmail());
        $user->username = $employee->getEmail();
        $user->setName($employee->getFirstName() . ' ' . $employee->getLastName());
        $user->setCompanyCode(CompanyCodes::FF);
        $user->password = Hash::make($employee->getPin());
        $user->save();
        $user->markEmailAsVerified();

        $employee->setUserId($user->getId());
        $employee->save();

        return $user;
    }

    public function filteredAll(EmployeeFilters $filters): LengthAwarePaginator
    {
        $query = Employees::filter(Employees::query()->select(['employees.*']), $filters);

        return $query->paginate(perPage: $filters->pageSize, page: $filters->page);
    }

    public function countSuppliersWithoutResidencePermit(): int
    {
        return Employees::query()
            ->whereHas('suppliers')
            ->where(function ($query) {
                $query->where('residence_permit', 0)
                    ->orWhereNull('residence_permit');
            })
            ->count();
    }

    public function countCompanyEmployeesWithoutResidencePermit(): int
    {
        $activeCompanyId = Auth::user()->getActiveCompanyId();

        return Employees::query()
            ->whereHas('companies', function ($query) use ($activeCompanyId) {
                $query->where('companies.id', $activeCompanyId);
            })
            ->where(function ($query) {
                $query->where('residence_permit', 0)
                    ->orWhereNull('residence_permit');
            })
            ->count();
    }

    /**
     * @return Collection
     */
    public function findByPosition(): Collection
    {
        return Employees::query()
            ->whereIn(DB::raw('LOWER(position)'), ['partyak'])
            ->get();
    }

    public function findAvailableEmployees(Carbon $date, string $searchTerm = ''): Collection
    {
        $query = Employees::query()
            ->whereDoesntHave('vacations', function ($query) use ($date) {
                $query->where('from', '<=', $date->format('Y-m-d'))
                    ->where('to', '>=', $date->format('Y-m-d'));
            })->whereIn(
                DB::raw('LOWER(position)'),
                [
                    'partyak',
                    'pomocný pracovník retail',
                    'uklízeč, pomocník',
                    'montér',
                    'zedník',
                    'koordinátor retail',
                    'kontrolor retail',
                    'koordinátor úklidových práci',
                    'partyak hot line',
                    'partak',
                ]
            );

        if (!empty($searchTerm)) {
            $query->where(DB::raw('LOWER(last_name)'), 'like', mb_strtolower($searchTerm) . '%');
        }

        return $query->orderBy(DB::raw('LOWER(last_name)'))->get();
    }

    public function getAllEmployees(string $searchTerm = ''): Collection
    {
        $query = Employees::query();

        if (!empty($searchTerm)) {
            $query->where(DB::raw('LOWER(last_name)'), 'like', mb_strtolower($searchTerm) . '%');
        }

        return $query->orderBy(DB::raw('LOWER(last_name)'))->get();
    }

    /**
     * @param string $role
     *
     * @return \Illuminate\Database\Eloquent\Collection|Employees[]
     */
    public function findByRole(string $role): Collection|array
    {
        return Employees::query()
            ->with(['roles'])
            ->whereHas('roles', function ($query) use ($role) {
                $query->where('role', $role);
            })->get();
    }
}