<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Repositories\TicketsRepository;
use App\Services\NotificationsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class NotifyExpiredSingleTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:notify-expired-single-tickets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify about overdue single tickets';

    protected ?NotificationsService $notificationsService = null;
    protected ?TicketsRepository $ticketsRepository = null;

    public function __construct()
    {
        parent::__construct();
        $this->notificationsService = app(NotificationsService::class);
        $this->ticketsRepository = app(TicketsRepository::class);
    }

    public function handle(): void
    {
        $user = User::find(2);
        Auth::setUser($user);

        $this->info('Checking for expired single tickets...');

        $expiredTickets = $this->ticketsRepository->findExpiredSingleTickets();

        if ($expiredTickets->isEmpty()) {
            $this->info('No expired single tickets found.');

            return;
        }

        $this->info('Found ' . $expiredTickets->count() . ' expired single tickets.');

        foreach ($expiredTickets as $ticket) {

            if ($ticket->trashed()) {
                continue;
            }

            $this->info('Processing ticket ID: ' . $ticket->getId());
            $this->ticketsRepository->setExpired($ticket->getId());
            $this->notificationsService->ticketExpiredNotification($ticket);
        }

        $this->info('Finished processing expired single tickets.');
    }
}


