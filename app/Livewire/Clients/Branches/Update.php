<?php

declare(strict_types=1);

namespace App\Livewire\Clients\Branches;

use App\Livewire\Forms\ClientBranchForm;
use App\Models\ClientBranches;
use App\Repositories\TransportationRepository;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class Update extends Component
{
    public ClientBranchForm $form;

    public function mount(ClientBranches $branch)
    {
        $this->form->setClient($branch->client);
        $this->form->setClientId($branch->client->getId());
        $this->form->setBranch($branch);
    }

    public function render()
    {
        return view('pages/clients/branches.livewire.update', [
            'action' => 'update',
        ]);
    }

    #[On('client.branch.update.latitude')]
    public function updateLatitude($latitude)
    {
        $this->form->setLatitude($latitude);
    }

    #[On('client.branch.update.longitude')]
    public function updateLongitude($longitude)
    {
        $this->form->setLongitude($longitude);
    }

    #[On('client_branch.change.transportation_id')]
    public function changeTransportationId(int $transportation_id): void
    {
        $this->form->setTransportationId($transportation_id);
        $transportationRepository = app(TransportationRepository::class);
        $this->form->setTransportation($transportationRepository->find($transportation_id));
    }

    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Branch updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
