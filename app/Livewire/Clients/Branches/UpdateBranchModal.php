<?php

declare(strict_types=1);

namespace App\Livewire\Clients\Branches;

use App\Livewire\Forms\ClientBranchForm;
use App\Models\ClientBranches;
use App\Models\Clients;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\TransportationRepository;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateBranchModal extends Component
{
    public ClientBranchForm $form;

    public function mount(Clients $client)
    {
        $this->form->setClient($client);
        $this->form->setClientId($client->getId());
    }

    public function render()
    {
        return view('pages/clients/branches.livewire.modal', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.branch')]
    public function changeBranch(int $branchId, int $clientId)
    {
        $this->form->setClientId($clientId);
        $this->form->setBranchId($branchId);
        $this->form->setBranch(ClientBranches::findOrFail($branchId));
    }

    #[On('client.branch.delete')]
    public function delete(int $branchId)
    {
        $branch = ClientBranches::where('id', $branchId)->first();

        if ($branch instanceof ClientBranches) {
            $branch->delete();
        }

        $this->dispatch('success', __('Branch deleted'));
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
            $this->reset();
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
