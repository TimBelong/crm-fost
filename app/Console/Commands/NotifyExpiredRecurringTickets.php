<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Tickets;
use App\Models\User;
use App\Repositories\TicketsRepository;
use App\Services\NotificationsService;
use App\Services\TicketsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class NotifyExpiredRecurringTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:notify-expired-recurring-tickets';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify about overdue tickets';
    /**
     * @var NotificationsService|null
     */
    protected ?NotificationsService $notificationsService = null;
    /**
     * @var TicketsService|null
     */
    protected ?TicketsService $ticketsService = null;
    /**
     * @var TicketsRepository|null
     */
    protected ?TicketsRepository $ticketsRepository = null;

    public function __construct()
    {
        parent::__construct();
        $this->notificationsService = app(NotificationsService::class);
        $this->ticketsService = app(TicketsService::class);
        $this->ticketsRepository = app(TicketsRepository::class);
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $user = User::find(2);
        Auth::setUser($user);

        $this->info('Checking for expired tickets...');

        $expiredTickets = $this->ticketsRepository->findExpiredRecurringTickets();

        if ($expiredTickets->isEmpty()) {
            $this->info('No expired tickets found.');

            return;
        }

        $this->info('Found ' . $expiredTickets->count() . ' expired tickets.');

        foreach ($expiredTickets as $ticket) {
            if ($ticket->parent?->trashed() || $ticket->trashed()) {
                continue;
            }

            $this->ticketsRepository->setExpired($ticket->getId());
            $this->info('Processing ticket ID: ' . $ticket->getId());
            if ($ticket->parent?->trashed()) {
                return;
            }
            $this->notificationsService->ticketExpiredNotification($ticket);
        }

        $this->info('Finished processing expired tickets.');
    }
}