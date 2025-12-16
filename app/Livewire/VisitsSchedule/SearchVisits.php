<?php

declare(strict_types=1);

namespace App\Livewire\VisitsSchedule;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Symfony\Component\Serializer\Serializer;

class SearchVisits extends Component
{
    #[Url]
    public ?int $client_id = null;
    #[Url]
    public ?int $client_branch_id = null;
    #[Url]
    public ?string $visit_type = null;
    protected ?Clients $client = null;
    protected ?ClientBranches $clientBranch = null;
    protected ?ClientsRepository $clientRepository = null;
    protected ?ClientBranchesRepository $clientBranchesRepository = null;

    public function render()
    {
        return view('pages/visits-schedule.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function __construct()
    {
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
        $this->clientRepository = app(ClientsRepository::class);
    }

    public function boot()
    {
        if ($this->getClientBranchId() !== null) {
            $this->setClientBranch($this->clientBranchesRepository->find($this->getClientBranchId()));
        }
    }

    #[On('visit.search.change.client-branch')]
    public function changeClientBranch(?int $clientBranchId)
    {
        $this->setClientBranchId($clientBranchId);
        $this->setClientBranch($this->clientBranchesRepository->find($clientBranchId));
        $this->dispatch('visit.search', $this->all());
    }

    #[On('visit.search.change.client-id')]
    public function changeClientId(?int $clientId)
    {
        $this->setClientId($clientId);
        $this->setClient($this->clientRepository->find($clientId));
        $this->dispatch('visit.search', $this->all());
    }

    #[On('visit.search.change.visit-type')]
    public function changeVisitType(?string $visitType)
    {
        $this->setVisitType($visitType);
        $this->dispatch('visit.search', $this->all());
    }

    public function search(Serializer $serializer): void
    {
        $this->dispatch('visit.search', $this->all());
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('visit.reset', $this->all());
    }

    /**
     * @return int|null
     */
    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    /**
     * @param int|null $client_id
     *
     * @return SearchVisits
     */
    public function setClientId(?int $client_id): SearchVisits
    {
        $this->client_id = $client_id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranch(?ClientBranches $clientBranch = null): void
    {
        $this->clientBranch = $clientBranch;
    }

    /**
     * @return \App\Models\ClientBranches|null
     */
    public function getClientBranch(): ?ClientBranches
    {
        return $this->clientBranch;
    }

    public function getBranchName(): ?string
    {
        return $this->clientBranch?->getLabel();
    }

    public function getClientName(): ?string
    {
        return $this->client?->getName();
    }

    /**
     * @param int|null $client_branch_id
     *
     * @return SearchVisits
     */
    public function setClientBranchId(?int $client_branch_id): SearchVisits
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getVisitType(): ?string
    {
        return $this->visit_type;
    }

    /**
     * @param string|null $visit_type
     *
     * @return SearchVisits
     */
    public function setVisitType(?string $visit_type): SearchVisits
    {
        $this->visit_type = $visit_type;

        return $this;
    }

    /**
     * @return \App\Models\Clients|null
     */
    public function getClient(): ?Clients
    {
        return $this->client;
    }

    /**
     * @param \App\Models\Clients|null $client
     *
     * @return SearchVisits
     */
    public function setClient(?Clients $client): SearchVisits
    {
        $this->client = $client;

        return $this;
    }
}
