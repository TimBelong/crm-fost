<?php

namespace App\Console\Commands;

use App\Models\Files;
use App\Repositories\FilesRepository;
use Illuminate\Console\Command;

class CreateThumbnails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-thumbnails {limit?}';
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
        $limit = $this->argument('limit') ?? null;
        $filesRepository = app(FilesRepository::class);

        $fileQuery = Files::query()
            ->whereIn('extension', ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'JPG', 'JPEG', 'PNG'])
            ->where('has_thumbnail', 0);

        if ($limit) {
            $fileQuery->limit((int)$limit);
        }

        $files = $fileQuery->orderByDesc('id')->get();

        /** @var Files $file */
        foreach ($files as $file) {
            if ($file->isImage() === false || $file->hasThumbnail()) {
                continue;
            }
            $result = $filesRepository->createThumbnail($file);
            $file->setHasThumbnail($result ? 1 : 0);
            $file->save();
            $this->info(
                'Thumbnail created for file ID: ' . $file->getId() . ' - ' . $file->getName() . ' ('
                . $file->getRelationType() . ' - ' . $file->getRelationId() . ')'
            );
        }
    }
}
