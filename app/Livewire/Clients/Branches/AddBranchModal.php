<?php

declare(strict_types=1);

namespace App\Livewire\Clients\Branches;

use App\Livewire\Forms\ClientBranchForm;
use App\Models\Clients;
use App\Repositories\TransportationRepository;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddBranchModal extends Component
{
    public ClientBranchForm $form;

    public function mount(Clients $client)
    {
        $this->form->setClient($client);
        $this->form->setClientId($client->getId());
        $this->form->setCompanyId($client->getCompanyId());
    }

    public function render()
    {
        return view('pages/clients/branches.livewire.modal', [
            'action' => 'add',
        ]);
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
            $this->form->store();
            $this->dispatch('success', __('Branch added'));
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
