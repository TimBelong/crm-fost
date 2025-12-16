<?php

declare(strict_types=1);

namespace App\Livewire\Clients;

use App\Models\ClientBranches;
use App\Repositories\ClientBranchesRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchClientBranches extends Component
{
    #[Url]
    public ?int $client_branch_id = null;
    #[Url]
    public ?string $client_branch_number = null;
    #[Url]
    public ?string $client_branch_run = null;
    #[Url]
    public ?string $client_branch_address = null;
    public ?ClientBranches $branch = null;
    private ClientBranchesRepository $clientBranchesRepository;

    public function __construct()
    {
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/clients.branches.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function search(): void
    {
        $this->dispatch('client-branch.search', $this->all());
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('clients.reset', $this->all());
    }

    #[On('client.search.change.branch')]
    public function changeClientBranch(?int $branchId): void
    {
        $this->setBranchId($branchId);
        $this->setBranch($this->clientBranchesRepository->find($branchId));
        $this->skipRender();
    }

    #[On('client.search.change.run_type')]
    public function changeRunType(?string $run): void
    {
        $this->setBranchRun($run);
        $this->skipRender();
    }

    /**
     * @return int|null
     */
    public function getBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    /**
     * @param int|null $client_branch_id
     *
     * @return SearchClientBranches
     */
    public function setBranchId(?int $client_branch_id): SearchClientBranches
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBranchNumber(): ?string
    {
        return $this->client_branch_number;
    }

    /**
     * @param string|null $client_branch_number
     *
     * @return SearchClientBranches
     */
    public function setBranchNumber(?string $client_branch_number): SearchClientBranches
    {
        $this->client_branch_number = $client_branch_number;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBranchRun(): ?string
    {
        return $this->client_branch_run;
    }

    /**
     * @param string|null $client_branch_run
     *
     * @return SearchClientBranches
     */
    public function setBranchRun(?string $client_branch_run): SearchClientBranches
    {
        $this->client_branch_run = $client_branch_run;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBranchAddress(): ?string
    {
        return $this->client_branch_address;
    }

    /**
     * @param string|null $client_branch_address
     *
     * @return SearchClientBranches
     */
    public function setBranchAddress(?string $client_branch_address): SearchClientBranches
    {
        $this->client_branch_address = $client_branch_address;

        return $this;
    }

    public function getBranch(): ?ClientBranches
    {
        return $this->branch;
    }

    public function setBranch(?ClientBranches $branch): SearchClientBranches
    {
        $this->branch = $branch;

        return $this;
    }

    public function getBranchLabel(): ?string
    {
        return $this->branch?->getLabel();
    }
}