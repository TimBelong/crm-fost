<?php

namespace App\Console\Commands;

use App\Models\Tickets;
use App\Models\User;
use App\Repositories\TicketsRepository;
use App\Services\NotificationsService;
use App\Services\TicketsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class GenerateRecurringTickets extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tickets:generate-recurring';
    /**
     * The console command description.
     */
    protected $description = 'Generate recurring tickets based on parent tickets with infinite recurrence or valid due dates.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $user = User::find(2);
        Auth::setUser($user);

        /** @var TicketsRepository $ticketsRepository */
        $ticketsRepository = app(TicketsRepository::class);

        $parentTickets = $ticketsRepository->getParentRecurringTickets();

        /** @var TicketsService $ticketsService */
        $ticketsService = app(TicketsService::class);
        
        /** @var NotificationsService $notificationsService */
        $notificationsService = app(NotificationsService::class);

        foreach ($parentTickets as $parentTicket) {
            $ticketsService->checkParentTicketUpdates($parentTicket);

            if ($parentTicket->children()->count() === 0) {
                $ticket = $ticketsRepository->insert(
                    array_merge($parentTicket->toArray(), [
                        'parent_id' => $parentTicket->getId(),
                        'due_date' => $parentTicket->getDueDate(),
                    ]),
                    $parentTicket->departments()->get()->toArray(),
                    $parentTicket->assignedTo()->get()->toArray(),
                    $parentTicket->attachments,
                    $parentTicket->comments
                );
                
                $notificationsService->createTicketReminder($ticket);
                
                $this->info("New ticket created for ticket with parent_id: {$parentTicket->getId()}");
            } elseif ($parentTicket->activeChildren()->count() < 3) {
                /** @var Tickets $lastChildTicket */
                $lastChildTicket = $parentTicket->children()->orderBy('id', 'desc')->first();

                if ((is_null($parentTicket->recurring_date) || !$parentTicket->recurring_date->isPast())) {
                    $ticketsService->generateRecurringChild($parentTicket, $lastChildTicket);

                    $this->info("New ticket created for ticket with parent_id: {$parentTicket->getId()}");
                }
            }
        }

        $this->info('Generation of recurring tickets is finished.');
    }
}