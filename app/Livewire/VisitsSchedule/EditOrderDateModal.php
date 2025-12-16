<?php

namespace App\Livewire\VisitsSchedule;

use App\Livewire\Orders\OrderComponent;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class EditOrderDateModal extends OrderComponent
{
    #[On('modal.update.order_until_date')]
    public function mountOrder(int $orderId)
    {
        $this->form->setClientBranch($this->order->branch);
        $this->form->setClient($this->order->client);
        $this->form->setClientBranchId($this->order->branch->getId());
        $this->form->setClientId($this->order->client->getId());
        $this->form->setType($this->order->type);

        $this->form->setVisitsId(
            $this->order->visits->map(function (VisitsSchedule $visit) {
                return [
                    'id' => $visit->getId(),
                    'text' => Carbon::parse($visit->getDate())->format('d.m.Y'),
                ];
            })->toArray()
        );
    }

    public function render()
    {
        return view('pages/visits-schedule.livewire.edit-order-date', [
            'action' => 'update',
        ]);
    }

    public function save()
    {
        try {
            $this->order->visits()->sync(Arr::pluck($this->form->getVisitsId(), 'id'));
            $this->dispatch('success', __('Order visit date updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', $e->getMessage());
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}