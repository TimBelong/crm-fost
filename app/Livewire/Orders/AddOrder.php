<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Enums\OrderOptions;
use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Enums\VisitTypes;
use App\Models\ClientBranches;
use App\Models\Files;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use App\Services\FilesService;
use Auth;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class AddOrder extends OrderComponent
{
    protected $listeners
        = [
            'livewire-upload-start' => 'startLoading',
            'livewire-upload-finish' => 'finishLoading',
        ];

    public function startLoading()
    {
    }

    public function finishLoading()
    {
    }

    public function createOrderFromFile(): void
    {
        /** @var FilesService $fileScannerService */
        $fileScannerService = app(FilesService::class);

        $orderScan = $fileScannerService->scanOrderPdf($this->file);

        if ($orderScan->isOk()) {
            if (empty($this->form->getOrderNumber())) {
                $this->form->setOrderNumber($orderScan->getOrderNumber());
            }

            if (empty($this->form->getClientId())) {
                $this->form->setClientId($orderScan->getClient()?->getId());
                $this->form->setClient($orderScan->getClient());
            }

            if (empty($this->form->getClientBranchId())) {
                if ($orderScan->getBranch() instanceof ClientBranches) {
                    $this->form->setClientBranchId($orderScan->getBranch()->getId());
                    $this->form->setClientBranch($orderScan->getBranch());
                    if (empty($this->form->getRun())) {
                        $this->form->setRun($orderScan->getBranch()->getRun());
                    }
                }
            }

            if (empty($this->form->getType())) {
                $this->form->setType($orderScan->getType());
            }

            if (empty($this->form->getVisitsId()) && !empty($orderScan->getVisitDate())
                && $this->form->getType() === OrderTypes::CUMULATIVE) {
                $this->form->setUntilDate(Carbon::parse($orderScan->getVisitDate())->format('Y-m-d'));

                /** @var VisitsScheduleRepository $visitRepository */
                $visitRepository = app(VisitsScheduleRepository::class);

                if (!empty($this->form->getClientBranchId())) {
                    $visit = $visitRepository->findByDate(
                        $this->form->getClientBranchId(),
                        Carbon::parse($orderScan->getVisitDate()),
                        VisitTypes::CUMULATIVE
                    );

                    if ($visit instanceof VisitsSchedule) {
                        $this->changeVisit($visit->getId(), Carbon::parse($visit->getDate())->format('d.m.Y'));
                    }
                }
            } elseif (empty($this->form->getUntilDate()) && $this->form->getType() === OrderTypes::REGULAR) {
                $this->form->setUntilDate(Carbon::parse($orderScan->getVisitDate())->format('Y-m-d'));
            }

            if (empty($this->form->getNote())) {
                $this->form->setNote($orderScan->getNote());
            }

            if (empty($this->form->getHmg())) {
                if ($this->form->getType() === OrderTypes::CUMULATIVE) {
                    $this->form->setHmg(OrderOptions::HMG);
                } else {
                    $this->form->setHmg(OrderOptions::EXT);
                }
            }

            if (empty($this->form->getClientNotificationMail())) {
                $this->form->setClientNotificationMail($orderScan->getClientNotificationMail());
            }
        } else {
            $this->form->setErrorMessage($orderScan->getErrorMessage());
        }
    }

    public function mount(): void
    {
        $this->form->setCompanyId(Auth::user()->activeCompany->getId());

        if ($this->orderType !== OrderTypes::ALL) {
            $this->form->setType($this->orderType);
        }
    }

    #[On('order.file.uploaded')]
    public function addMainFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setFile($this->file);
        $this->createOrderFromFile();
        $this->dispatch('files.main.uploaded', $fileUuid);
        $this->dispatch('order-update-main-file', $this->file);
    }

    #[On('order.file.cancel.uploaded')]
    public function addCancelFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->cancelFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setCancelFile($this->cancelFile);
        $this->dispatch('files.cancel.uploaded', $fileUuid);
        $this->dispatch('order-update-cancel-file', $this->cancelFile);
    }

    #[On('order.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->addAttachment($file);
    }

    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/orders.livewire.form', [
            'action' => 'add',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            if ($this->file === null) {
                $this->form->errorMessage = 'Main file must be uploaded before creating the order.';

                return;
            }

            if ($this->form->getStatus() === null) {
                $this->form->setStatus(OrderStatuses::IN_PROGRESS);
            }

            if ($this->form->getWorkStatus() === null) {
                $this->form->setWorkStatus(OrderWorkStatuses::IN_PROGRESS);
            }

            if ($this->file instanceof Files) {
                $this->form->setFile($this->file);
            }

            if ($this->cancelFile instanceof Files) {
                $this->form->setCancelFile($this->cancelFile);
            }

            if ($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            $this->form->store();
            $this->dispatch('success', __('Order created'));

            return redirect()->route('orders.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return null;
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
