<?php

namespace App\Livewire\Forms;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\Transportation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class ClientBranchForm extends Form
{
    public ?Clients $client = null;
    public ?ClientBranches $branch = null;
    public ?Transportation $transportation = null;
    #[Validate('required|integer')]
    public ?int $client_id = null;
    #[Validate('integer|nullable')]
    public ?int $branch_id = null;
    #[Validate('required|integer')]
    public ?int $company_id = null;
    #[Validate('required|string')]
    public string|null $number = null;
    #[Validate('string|nullable')]
    public ?string $name = null;
    #[Validate('required|string')]
    public ?string $city = null;
    #[Validate('string|nullable')]
    public ?string $address = null;
    #[Validate('string|nullable')]
    public ?string $zip = null;
    #[Validate('string|nullable')]
    public ?string $provence = null;
    #[Validate('string|nullable')]
    public ?string $run = null;
    #[Validate('string|nullable')]
    public ?string $lc = null;
    #[Validate('string|nullable')]
    public ?string $gln = null;
    #[Validate('string|nullable')]
    public ?string $contact_person = null;
    #[Validate('string|nullable')]
    public ?string $email = null;
    #[Validate('string|nullable')]
    public ?string $phone = null;
    #[Validate('string|nullable')]
    public ?string $mobile = null;
    #[Validate('string|nullable')]
    public ?string $latitude = null;
    #[Validate('string|nullable')]
    public ?string $longitude = null;
    #[Validate('int|nullable')]
    public ?int $transportation_id = null;

    public function setClient(Clients $client)
    {
        $this->client = $client;
    }

    public function setBranch(ClientBranches $branch)
    {
        $this->branch = $branch;
        $this->setCompanyId($branch->getCompanyId());
        $this->setNumber($branch->getNumber());
        $this->setName($branch->getName());
        $this->setCity($branch->getCity());
        $this->setAddress($branch->getAddress());
        $this->setZip($branch->getZip());
        $this->setProvence($branch->getProvence());
        $this->setRun($branch->getRun());
        $this->setLc($branch->getLc());
        $this->setGln($branch->getGln());
        $this->setContactPerson($branch->getContactPerson());
        $this->setEmail($branch->getEmail());
        $this->setPhone($branch->getPhone());
        $this->setMobile($branch->getMobile());
        $this->setLatitude($branch->getLatitude());
        $this->setLongitude($branch->getLongitude());
        $this->setTransportationId($branch->getTransportationId());
        $this->setTransportation($branch->getTransportation());
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): ClientBranchForm
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): ClientBranchForm
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function setClientId(?int $client_id): void
    {
        $this->client_id = $client_id;
    }

    public function getBranchId(): ?int
    {
        return $this->branch_id;
    }

    public function setBranchId(?int $service_id): void
    {
        $this->branch_id = $service_id;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): void
    {
        $this->company_id = $company_id;
    }

    public function getNumber(): int|string|null
    {
        return $this->number;
    }

    public function setNumber(int|string|null $number): void
    {
        $this->number = $number;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function setZip(?string $zip): void
    {
        $this->zip = $zip;
    }

    public function getProvence(): ?string
    {
        return $this->provence;
    }

    public function setProvence(?string $provence): void
    {
        $this->provence = $provence;
    }

    public function getRun(): ?string
    {
        return $this->run;
    }

    public function setRun(?string $run): void
    {
        $this->run = $run;
    }

    public function getLc(): ?string
    {
        return $this->lc;
    }

    public function setLc(?string $lc): void
    {
        $this->lc = $lc;
    }

    public function getGln(): ?string
    {
        return $this->gln;
    }

    public function setGln(?string $gln): void
    {
        $this->gln = $gln;
    }

    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    public function setContactPerson(?string $contact_person): void
    {
        $this->contact_person = $contact_person;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): void
    {
        $this->mobile = $mobile;
    }

    public function getTransportationId(): ?int
    {
        return $this->transportation_id;
    }

    public function setTransportationId(?int $transportation_id): void
    {
        $this->transportation_id = $transportation_id;
    }

    public function getTransportationLabel(): ?string
    {
        return $this->transportation?->getLabel();
    }

    public function setTransportation(?Transportation $transportation): void
    {
        $this->transportation = $transportation;
    }

    public function getTransportation(): ?Transportation
    {
        return $this->transportation;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            ClientBranches::create($this->all());
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->branch->update($this->all());
    }
}
