<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Files;
use App\Models\Orders;
use App\Models\User;
use App\Repositories\OrdersRepository;
use App\Services\FilesService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Throwable;

class RescanOrderEmailsCommand extends Command
{
    protected $signature = 'orders:rescan-emails';
    protected $description = 'Rescan order files to extract missing email addresses';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $user = User::find(2);
        Auth::setUser($user);
        $this->info('Starting to rescan orders with missing email addresses...');

        /** @var OrdersRepository $ordersRepository */
        $ordersRepository = app(OrdersRepository::class);
        /** @var FilesService $filesService */
        $filesService = app(FilesService::class);

        $orders = $ordersRepository->findOrdersWithEmptyNotificationEmail();
        $ordersCount = $orders->count();

        if ($ordersCount === 0) {
            $this->info('No orders with missing email addresses found.');
            return;
        }

        $this->info("Found {$ordersCount} orders with missing email addresses.");
        $updatedCount = 0;

        foreach ($orders as $order) {
            if (!$order->file instanceof Files) {
                continue;
            }

            try {
                $scan = $filesService->scanOrderPdf($order->file);

                if (!$scan->isOk()) {
                    $this->warn("Order #{$order->getId()} - Error: " . $scan->getErrorMessage());
                    continue;
                }

                $email = $scan->getClientNotificationMail();

                if (!empty($email)) {
                    $ordersRepository->updateClientNotificationEmail($order->getId(), $email);
                    $this->info("Updated email to {$email} for order #{$order->getId()}");
                    $updatedCount++;
                }
            } catch (Throwable $e) {
                $this->error("Error processing order #{$order->getId()}: {$e->getMessage()}");
            } finally {
                $this->info("Finished processing order #{$order->getId()}");
            }

            sleep(3);
        }

        $this->info("Updated email addresses for {$updatedCount} out of {$ordersCount} orders.");
        $this->info('Rescan of order emails is finished.');
    }
}