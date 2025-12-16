<?php

namespace App\Console\Commands\Test;

use App\Repositories\FilesRepository;
use Illuminate\Console\Command;

class Thumbnail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:thumbnail-test {fileId?}';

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

        $fileId = $this->argument('fileId') ?? null;

        if (empty($fileId)) {
            $this->info('No file ID provided. Please provide a file ID to test thumbnail creation.');
            return;
        }

        $filesRepository = app(FilesRepository::class);
        $file = $filesRepository->find($fileId);

        if (!$file) {
            $this->error('File not found with ID: ' . $fileId);
            return;
        }

        if ($file->isImage() === false) {
            $this->error('The file is not an image.');
            return;
        }

        if ($file->hasThumbnail()) {
            $this->info('Thumbnail already exists for this file.');
            return;
        }

        $filesRepository->createThumbnail($file);
        $this->info('Thumbnail created successfully for file ID: ' . $fileId);
    }
}
