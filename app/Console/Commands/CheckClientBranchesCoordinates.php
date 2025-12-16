<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Models\Notifications;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\NotificationsRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckClientBranchesCoordinates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-client-branches-coordinates {--clientId= : (Optional) Filter by client ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks client branches for empty coordinates and sends a notification';

    /**
     * Execute the console command.
     */
    public function handle(
        ClientBranchesRepository $clientBranchesRepository,
        NotificationsRepository $notificationsRepository
    ): int {
        $this->info('Starting check for client branches without coordinates...');

        try {
            // Get optional clientId (null if not provided)
            $clientId = $this->option('clientId') ? (int) $this->option('clientId') : null;

            $branchesWithoutCoordinates = $clientBranchesRepository->getBranchesWithoutCoordinates($clientId);

            if ($branchesWithoutCoordinates->isEmpty()) {
                $this->info('All client branches have coordinates. No notification needed.');
                return self::SUCCESS;
            }

            $this->info('Found ' . $branchesWithoutCoordinates->count() . ' branches without coordinates.');

            $branchesData = $branchesWithoutCoordinates->map(fn ($branch) => [
                'id'   => $branch->getId(),
                'name' => $branch->getLabel(),
            ])->toArray();

            $contactEmail = config('notifications.admin_email', 'mykhailo.kondrachyn@foster24.com');
//            $contactEmail = config('notifications.admin_email', 'buga1234@gmail.com');

            $notification = $notificationsRepository->insert(
                type:        NotificationTypes::MISSING_BRANCH_COORDINATES,
                contactType: ContactTypes::EMAIL,
                contact:     $contactEmail,
                content:     (string) count($branchesData),
                clientId:    $clientId
            );

            if ($notification instanceof Notifications) {
                $this->info('Notification created successfully.');
                return self::SUCCESS;
            } else {
                $this->error('Failed to create notification.');
                return self::FAILURE;
            }
        } catch (Throwable $exception) {
            $this->error('Error: ' . $exception->getMessage());
            Log::error('Error in CheckClientBranchesCoordinates', [
                'message'   => $exception->getMessage(),
                'exception' => $exception,
            ]);

            if (app()->bound('sentry')) {
                app('sentry')->captureException($exception);
            }

            return self::FAILURE;
        }
    }
}