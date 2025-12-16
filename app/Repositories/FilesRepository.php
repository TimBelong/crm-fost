<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Filters\Api\FilesFilters;
use App\Models\Files;
use App\Models\VisitsSchedule;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;
use Sentry;
use Throwable;

class FilesRepository extends AbstractRepository
{
    /**
     * @return Files[]|Collection
     */
    public function all(): Collection|array
    {
        return Files::all();
    }

    public function find($id): Model|Collection|Files|array|null
    {
        return Files::find($id);
    }

    public function create($attributes): Model|Files
    {
        return Files::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Files::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Files::find($id)->delete();
    }

    public function getFileFromBase64(string $base64): ?UploadedFile
    {
        $split = explode(',', substr($base64, 5), 2);
        $mime = $split[0];
        $imgDate = $split[1];
        $mimeSplitWithoutBase64 = explode(';', $mime, 2);
        $mimeSplit = explode('/', $mimeSplitWithoutBase64[0], 2);

        if (count($mimeSplit) == 2) {
            // get file extension
            $extension = $mimeSplit[1];
            // decode base64 string
            $fileBinaryData = base64_decode($imgDate);
            // create filename

            // temporarily store the decoded data on the filesystem to be able to use it later on
            $tmpFileName = tempnam(sys_get_temp_dir(), 'medialibrary');
            file_put_contents($tmpFileName, $fileBinaryData);

            $tmpFileObject = new File($tmpFileName);

            $tmpFileObjectPathName = $tmpFileObject->getPathname();

            return new UploadedFile(
                $tmpFileObjectPathName,
                $tmpFileObject->getFilename(),
                $tmpFileObject->getMimeType(),
                0,
                true
            );
        }

        return null;
    }

    public function createThumbnail(Files $file): bool
    {
        try {
            if ($file->isImage() === false) {
                return false;
            }

            if ($file->hasThumbnail()) {
                return true;
            }

            $manager = new ImageManager(new Driver());
            $s3Path = 'public/' . $file->getType() . '/' . $file->getUuid() . '.' . $file->getExtension();

            if (Storage::disk('s3')->exists($s3Path)) {
                $imageData = Storage::disk('s3')->get($s3Path);
                $image = $manager->read($imageData);
                $image->orient();
                $image->scale(height: 300);
                $encoded = $image->encodeByExtension($file->getExtension(), quality: 85);
                $thumbnailPath = 'public/thumbnails/' . $file->getType() . '/' . $file->getUuid() . '.' . $file->getExtension();

                Storage::disk('s3')->put($thumbnailPath, (string)$encoded, 'public');
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
            return false;
        }

        return true;
    }

    public function rotation(int $id, string $rotation): void
    {
        /** @var Files $file */
        $file = Files::find($id);
        $file->setRotation($rotation);
        $file->save();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Files::query()
            ->select(
                [
                    'files.id',
                    DB::raw('files.name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('files.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    public function attachFileToModel(
        ?Files $file,
        int $relationId,
        string $relationType,
    ): void {
        if ($file instanceof Files && $file->exists) {
            $file->setRelationId($relationId);
            $file->setRelationType($relationType);
            $file->save();
        }
    }

    public function filteredAll(FilesFilters $filters): LengthAwarePaginator
    {
        $query = Files::filter(Files::query()->select(['files.*']), $filters);

        return $query->paginate(perPage: $filters->pageSize, page: $filters->page);
    }

    public function findMultiple(array $ids): Collection
    {
        return Files::whereIn('id', $ids)
            ->where('status', '!=', 'deleted')
            ->get();
    }

    /**
     * Get all PDF files from active orders of a visit
     */
    public function getPdfFilesFromVisitOrders(VisitsSchedule $visit): array
    {
        return $visit->activeOrdersWithParent()
            ->map(fn($order) => $order->file)
            ->filter(fn(?Files $file) => $file && $file->isPdf())
            ->values()
            ->all();
    }
}