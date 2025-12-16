<?php

declare(strict_types=1);

namespace App\Livewire\Files;

use App\Enums\FileTypes;
use App\Livewire\Files\Components\FilesComponent;
use App\Models\Files;
use Livewire\Attributes\On;

class SingleFileManager extends FilesComponent
{
    public ?Files $file = null;
    public string $label = '';
    public string $fileType = '';

    public function mount(?Files $file = null, string $fileType = ''): void
    {
        $this->file = $file;
        $this->fileType = $fileType;
        if ($file) {
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('order-update-main-file')]
    public function updateMainFile(?Files $file): void
    {
        if($file->getType() === FileTypes::ORDER && $this->fileType === FileTypes::ORDER) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('order-update-cancel-file')]
    public function updateCancelFile(?Files $file): void
    {
        if($file->getType() === FileTypes::ORDER_CANCEL && $this->fileType === FileTypes::ORDER_CANCEL) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('employees-update-residence-permit-file')]
    public function updateResidencePermitlFile(?Files $file): void
    {
        if($file->getType() === FileTypes::EMPLOYEE_RESIDENCE_PERMIT && $this->fileType === FileTypes::EMPLOYEE_RESIDENCE_PERMIT) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('employees-update-id-doc-file')]
    public function updateEmployeeIdDocFile(?Files $file): void
    {
        if($file->getType() === FileTypes::EMPLOYEE_ID_DOC && $this->fileType === FileTypes::EMPLOYEE_ID_DOC) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('supplier-update-contract-file')]
    public function updateContractFile(?Files $file): void
    {
        if($file->getType() === FileTypes::SUPPLIER_CONTRACT && $this->fileType === FileTypes::SUPPLIER_CONTRACT) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    #[On('supplier-update-price-list-file')]
    public function updatePriceListFile(?Files $file): void
    {
        if($file->getType() === FileTypes::SUPPLIER_PRICE_LIST && $this->fileType === FileTypes::SUPPLIER_PRICE_LIST) {
            $this->file = $file;
            $this->initializeFiles(collect([$file]));
        }
    }

    public function render()
    {
        return view('livewire.files.single-file-manager');
    }
} 