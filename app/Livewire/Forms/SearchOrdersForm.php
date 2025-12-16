<?php

namespace App\Livewire\Forms;

use App\Models\ClientBranches;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SearchOrdersForm extends Form
{
    public ?ClientBranches $branch = null;
    #[Validate('nullable|integer')]
    public ?int $client_branch_id = null;
    #[Validate('nullable|string')]
    public ?string $order_number = null;

    public function getBranch(): ?ClientBranches
    {
        return $this->branch;
    }

    public function setBranch(?ClientBranches $branch): SearchOrdersForm
    {
        $this->branch = $branch;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): SearchOrdersForm
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function getOrderNumber(): ?string
    {
        return $this->order_number;
    }

    public function setOrderNumber(?string $order_number): SearchOrdersForm
    {
        $this->order_number = $order_number;

        return $this;
    }

    public function search(): true
    {
        return true;
    }
}
