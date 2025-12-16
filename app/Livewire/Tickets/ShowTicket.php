<?php

declare(strict_types=1);

namespace App\Livewire\Tickets;

use App\Livewire\Tickets\Components\TicketComponent;
use App\Models\Companies;
use App\Models\Files;
use App\Models\Tickets;
use App\Repositories\TicketsRepository;
use Livewire\Attributes\On;


class ShowTicket extends TicketComponent
{
    public Companies $company;
    public ?Tickets $ticket = null;
    protected ?TicketsRepository $ticketsRepository = null;

    public function __construct()
    {
        parent::__construct();
        $this->ticketsRepository = app(TicketsRepository::class);
    }

    public function mount(): void
    {
        if ($this->ticket->attachments()->count() > 0) {
            $this->attachments = $this->ticket->attachments()->orderBy('created_at', 'desc')->get();
            $this->fileCounter = $this->attachments->count();
        }

        $this->logs = $this->ticket->auditLogs()->orderBy('created_at', 'desc')->get();
    }

    public function render()
    {
        return view('pages/tickets.livewire.show');
    }

    #[On('tickets.file.attachments.removed')]
    public function removeAttachment(): void
    {
        $this->ticket->refresh();
        $this->attachments = $this->ticket->attachments()->orderBy('created_at', 'desc')->get();
        $this->fileCounter = $this->attachments->count();
    }

    #[On('tickets.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $file->setRelationId($this->ticket->getId());
        $file->setRelationType(Tickets::class);
        $file->save();
        $this->addAttachment($file);
        $this->fileCounter = $this->attachments->count();
    }
}
