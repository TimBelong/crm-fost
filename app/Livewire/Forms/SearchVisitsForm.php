<?php

namespace App\Livewire\Forms;

use App\Models\ClientBranches;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SearchVisitsForm extends Form
{
    public ?ClientBranches $branch = null;
    #[Validate('nullable|integer')]
    public ?int $client_branch_id = null;

    public function setBranch(ClientBranches $branch)
    {
        $this->branch = $branch;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): SearchVisitsForm
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function search(): true
    {
        return true;
    }
}
