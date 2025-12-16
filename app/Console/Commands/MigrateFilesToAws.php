<?php

namespace App\Console\Commands;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Models\Files;
use App\Repositories\FilesRepository;
use App\Repositories\NotificationsRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Sentry;
use Throwable;

class MigrateFilesToAws extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-files-to-aws {limit?}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $limit = $this->argument('limit') ?? 2000;
            $files = Files::query()->where('storage_type', '=', 'local')->limit($limit)->get();

            $filesRepository = app(FilesRepository::class);

            if ($files->isEmpty()) {
                $this->info('No files to migrate.');

                $notificationRepository = app(NotificationsRepository::class);
                $notificationRepository->insert(
                    NotificationTypes::MIGRATE_FILES_TO_AWS,
                    ContactTypes::EMAIL,
                    'buga1234@gmail.com',
                    'No files to migrate to AWS S3.'
                );

                return;
            }

            /** @var Files $file */
            foreach ($files as $file) {
                $s3Path = 'public/' . $file->getType() . '/' . $file->getUuid() . '.' . $file->getExtension();

                if (Storage::disk('s3')->exists($s3Path)) {
                    $file->setStorageType('S3');
                    $file->save();
                    $this->info("File {$file->id} already exists in S3. Skipping migration.");
                    $this->info(
                        'Relaion type: ' . $file->getRelationType() . ' - Relation ID: ' . $file->getRelationId()
                    );
                    continue;
                }

                // Ensure the local file exists before attempting to read it
                if (!file_exists($file->getPath())) {
                    $this->error(
                        "Local file {$file->getId()} - {$file->getName()} does not exist at {$file->getPath()}"
                    );
                    $this->info(
                        'Relaion type: ' . $file->getRelationType() . ' - Relation ID: ' . $file->getRelationId()
                    );
                    $file->delete();
                    continue;
                }

                $this->info("Migrating file: {$file->id} - {$file->name}");

                // Upload to S3
                $result = Storage::disk('s3')->put(
                    $s3Path,
                    file_get_contents($file->getPath()),
                    'public'
                );

                if ($result) {
                    $this->info("File {$file->id} migrated successfully.");

                    // Optionally, delete the local file if needed
                    if (file_exists($file->getPath())) {
                        unlink($file->getPath());
                    }

                    $file->setStorageType('S3');
                    $file->save();

                    $thubnailCreateResult = $filesRepository->createThumbnail($file);
                    $file->setHasThumbnail((int)$thubnailCreateResult);
                    $file->save();

                    $this->info("Local file {$file->getName()} deleted after migration. {$file->getPath()}");
                    $this->info(
                        'Relaion type: ' . $file->getRelationType() . ' - Relation ID: ' . $file->getRelationId()
                    );
                } else {
                    $this->error("Failed to migrate file {$file->id}.");
                }
            }
        } catch (Throwable $e) {
            $this->error("An error occurred during migration: " . $e->getMessage());
            Sentry::captureException($e);
        }
    }
}
