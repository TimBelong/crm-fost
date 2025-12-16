<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Models\Files;
use App\Models\Orders;
use App\Models\Materials;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class UpdateOrder extends OrderComponent
{
    public function mount(): void
    {
        if ($this->order->file instanceof Files === false) {
            $this->file = new Files();
        } else {
            $this->file = $this->order->file;
        }

        if($this->order->cancelFile instanceof Files === false) {
            $this->cancelFile = new Files();
        } else {
            $this->cancelFile = $this->order->cancelFile;
        }

        if ($this->order->attachments()->count() > 0) {
            $this->attachments = $this->order->attachments()->orderBy('created_at', 'desc')->get();
        }

        if ($this->order->reports()->count() > 0) {
            $this->reports = $this->order->reports()->orderBy('created_at', 'desc')->get();
        }

        $this->form->fill($this->order->attributesToArray());
        $this->form->setUntilDate($this->order->getUntilDate()?->format('Y-m-d'));
        $this->form->setClientBranch($this->order->branch);
        $this->form->setCompany($this->order->company);
        $this->form->setOrder($this->order);
        $this->form->setRowOrder($this->order->getOrder());
        $this->form->setCompanyId($this->order->company->getId());
        $clientBranch = $this->clientBranchesRepository->find($this->form->getClientBranchId());

        $this->form->setClientBranch($clientBranch);
        $this->form->setClient($clientBranch?->client);
        $this->form->setClientId($clientBranch?->client?->getId());

        $this->form->setClient($this->clientsRepository->find($this->form->getClientId()));
        $this->orderType = $this->order->getType();

        $this->form->setVisitsId(
            $this->order->visits->map(function (VisitsSchedule $visit) {
                return [
                    'id' => $visit->getId(),
                    'text' => Carbon::parse($visit->getDate())->format('d.m.Y'),
                ];
            })->toArray()
        );

        $this->form->setMaterialsId(
            $this->order->materials->map(function (Materials $material) {
                return [
                    'id' => $material->getId(),
                    'text' => $material->getName(),
                ];
            })->toArray()
        );

        // Получаем логи аудита только если файл существует и имеет ID
        $this->logs = $this->file && $this->file->getId() 
            ? $this->file->auditLogs()->orderBy('created_at', direction: 'desc')->get()
            : collect();
    }

    #[On('order.file.uploaded')]
    public function addMainFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setFile($this->file);
        $this->dispatch('order-update-main-file', $this->file);
    }

    #[On('order.file.cancel.uploaded')]
    public function addCancelFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->cancelFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setCancelFile($this->cancelFile);
        $this->dispatch('order-update-cancel-file', $this->cancelFile);
    }

     #[On('order.file.attachments.uploaded')]
     public function addUploadedAttachment(string $fileUuid): void
     {
         /** @var Files $file */
         $file = Files::query()->where('uuid', '=', $fileUuid)->first();
         $file->setRelationId($this->order->getId());
         $file->setRelationType(Orders::class);
         $file->save();
         $this->addAttachment($file);
     }

     #[On('order.file.reports.uploaded')]
     public function addUploadedReport(string $fileUuid): void
     {
         /** @var Files $file */
         $file = Files::query()->where('uuid', '=', $fileUuid)->first();
         $file->setRelationId($this->order->getId());
         $file->setRelationType(Orders::class);
         $file->save();
         $this->addReports($file);
     }

    public function render()
    {
        return view('pages/orders.livewire.form', [
            'action' => 'update',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            $this->form->setClientBranch($this->order->branch);
            $this->form->setCompany($this->order->company);
            $this->form->setOrder($this->order);
            $this->form->setCompanyId($this->order->company->getId());
            $this->form->setFile($this->file);
            $this->form->setCancelFile($this->cancelFile);
            $this->form->update();
            $this->dispatch('success', __('Order updated'));

            return redirect()->route('orders.update', ['order' => $this->order->getId()]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return redirect()->route('orders.update', ['order' => $this->order->getId()]);
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
