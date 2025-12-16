<?php

declare(strict_types=1);

namespace App\Livewire\Invoices;

use App\Livewire\Invoices\Components\InvoiceComponent;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class AddInvoice extends InvoiceComponent
{
    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/invoices.livewire.form', [
            'action' => 'add',
        ]);
    }

    public function save()
    {
        try {
            if ($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            $this->form->store();
            $this->dispatch('success', __('Invoice created'));

            return redirect()->route('invoices.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return null;
    }
}
