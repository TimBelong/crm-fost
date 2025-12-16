<?php

declare(strict_types=1);

namespace App\Livewire\Employees;

use App\Models\Companies;
use App\Repositories\CompaniesRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchEmployees extends Component
{
    #[Url]
    public ?int $employee_company_id = null;
    #[Url]
    public ?string $employee_first_name = null;
    #[Url]
    public ?string $employee_last_name = null;
    #[Url]
    public ?string $employee_email = null;

    public ?Companies $company = null;
    private CompaniesRepository $companiesRepository;

   public function __construct()
   {
         $this->companiesRepository = app(CompaniesRepository::class);
   }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/employees.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function search(): void
    {
        $this->dispatch('employees.search', $this->all());
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('employees.reset', $this->all());
    }

    #[On('employee.search.change.company')]
    public function changeCompany(?int $companyId): void
    {
        $this->setEmployeeCompanyId($companyId);
        $this->setCompany($this->companiesRepository->find($companyId));
        $this->skipRender();
    }

    /**
     * @return string|null
     */
    public function getEmployeeFirstName(): ?string
    {
        return $this->employee_first_name;
    }

    /**
     * @param string|null $employee_first_name
     *
     * @return SearchEmployees
     */
    public function setEmployeeFirstName(?string $employee_first_name): SearchEmployees
    {
        $this->employee_first_name = $employee_first_name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEmployeeLastName(): ?string
    {
        return $this->employee_last_name;
    }

    /**
     * @param string|null $employee_last_name
     *
     * @return SearchEmployees
     */
    public function setEmployeeLastName(?string $employee_last_name): SearchEmployees
    {
        $this->employee_last_name = $employee_last_name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEmployeeEmail(): ?string
    {
        return $this->employee_email;
    }

    /**
     * @param string|null $employee_email
     *
     * @return SearchEmployees
     */
    public function setEmployeeEmail(?string $employee_email): SearchEmployees
    {
        $this->employee_email = $employee_email;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getEmployeeCompanyId(): ?int
    {
        return $this->employee_company_id;
    }

    /**
     * @param int|null $employee_company_id
     *
     * @return SearchEmployees
     */
    public function setEmployeeCompanyId(?int $employee_company_id): SearchEmployees
    {
        $this->employee_company_id = $employee_company_id;

        return $this;
    }

    public function getCompany(): ?Companies
    {
        return $this->company;
    }

    public function setCompany(?Companies $company): SearchEmployees
    {
        $this->company = $company;

        return $this;
    }

    public function getCompanyName(): ?string
    {
        return $this->company?->getName();
    }
}