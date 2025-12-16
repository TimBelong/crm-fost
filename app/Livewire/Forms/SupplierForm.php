<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\Files;
use App\Models\Suppliers;
use App\Services\SupplierService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class SupplierForm extends Form
{
    protected ?Files $contractFile = null;
    protected ?Files $priceListFile = null;
    /**
     * @var array|Collection|Files[]|null
     */
    protected array|Collection|null $attachments = null;
    protected array|Collection|null $activities = null;
    public ?Suppliers $supplier = null;
    public ?int $company_id = null;
    #[Validate('required|string')]
    public ?string $company_name = null;
    #[Validate('required|string')]
    public ?string $contact_person = null;
    #[Validate('required|string')]
    public ?string $phone = null;
    #[Validate('required|string|email')]
    public ?string $email = null;
    #[Validate('nullable|string')]
    public ?string $ico = null;
    #[Validate('nullable|date')]
    public ?string $contract_until_date = null;
    #[Validate('required|array')]
    public ?array $activities_id = null;

    /**
     * @param Suppliers $supplier
     */
    public function setSupplier(Suppliers $supplier): void
    {
        $this->supplier = $supplier;
        $this->company_name = $supplier->company_name;
        $this->company_id = $supplier->company_id;
        $this->contact_person = $supplier->contact_person;
        $this->phone = $supplier->phone;
        $this->email = $supplier->email;
        $this->ico = $supplier->ico;
        $this->contract_until_date = $supplier->contract_until_date;
    }

    /**
     * @return Suppliers|null
     */
    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    /**
     * @param int|null $company_id
     */
    public function setCompanyId(?int $company_id): void
    {
        $this->company_id = $company_id;
    }

    /**
     * @return string|null
     */
    public function getCompanyName(): ?string
    {
        return $this->company_name;
    }

    /**
     * @param string|null $company_name
     */
    public function setCompanyName(?string $company_name): void
    {
        $this->company_name = $company_name;
    }

    /**
     * @return string|null
     */
    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    /**
     * @param string|null $contact_person
     */
    public function setContactPerson(?string $contact_person): void
    {
        $this->contact_person = $contact_person;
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
     */
    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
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
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return string|null
     */
    public function getIco(): ?string
    {
        return $this->ico;
    }

    /**
     * @param string|null $ico
     */
    public function setIco(?string $ico): void
    {
        $this->ico = $ico;
    }

    /**
     * @return string|null
     */
    public function getContractUntilDate(): ?string
    {
        return $this->contract_until_date;
    }

    /**
     * @param string|null $contract_until_date
     */
    public function setContractUntilDate(?string $contract_until_date): void
    {
        $this->contract_until_date = $contract_until_date;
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
     * @return SupplierForm
     */
    public function setAttachments(array|Collection $attachments): SupplierForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    /**
     * @return Files|null
     */
    public function getContractFile(): ?Files
    {
        return $this->contractFile;
    }

    /**
     * @param Files|null $contractFile
     *
     * @return SupplierForm
     */
    public function setContractFile(?Files $contractFile): SupplierForm
    {
        $this->contractFile = $contractFile;

        return $this;
    }

    /**
     * @return Files|null
     */
    public function getPriceListFile(): ?Files
    {
        return $this->priceListFile;
    }

    /**
     * @param Files|null $priceListFile
     *
     * @return SupplierForm
     */
    public function setPriceListFile(?Files $priceListFile): SupplierForm
    {
        $this->priceListFile = $priceListFile;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getActivities(): array|Collection|null
    {
        return $this->activities;
    }

    /**
     * @param array|Collection|null $activities
     *
     * @return SupplierForm
     */
    public function setActivities(array|Collection|null $activities): SupplierForm
    {
        $this->activities = $activities;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getActivitiesId(): ?array
    {
        return $this->activities_id;
    }

    /**
     * @param array|null $activities_id
     *
     * @return SupplierForm
     */
    public function setActivitiesId(?array $activities_id): SupplierForm
    {
        $this->activities_id = $activities_id;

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

        try {
            $params = [
                'company_id' => $this->getCompanyId(),
                'company_name' => $this->getCompanyName(),
                'contact_person' => $this->getContactPerson(),
                'phone' => $this->getPhone(),
                'email' => $this->getEmail(),
                'ico' => $this->getIco(),
                'contract_until_date' => $this->getContractUntilDate(),
            ];

            /** @var SupplierService $supplierService */
            $supplierService = app(SupplierService::class);
            $supplierService->create(
                $params,
                $this->getActivitiesId(),
                $this->getContractFile(),
                $this->getPriceListFile(),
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
        $this->validate();

        DB::beginTransaction();

        try {
            $params = [
                'company_id' => $this->getCompanyId(),
                'company_name' => $this->getCompanyName(),
                'contact_person' => $this->getContactPerson(),
                'phone' => $this->getPhone(),
                'email' => $this->getEmail(),
                'ico' => $this->getIco(),
                'contract_until_date' => $this->getContractUntilDate(),
            ];

            /** @var SupplierService $supplierService */
            $supplierService = app(SupplierService::class);
            $supplierService->update(
                $this->supplier,
                $params,
                $this->getActivitiesId(),
                $this->getContractFile(),
                $this->getPriceListFile(),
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
}
