<?php

namespace App\Services\Storage;

use App\Models\Files;
use App\Models\Orders;
use Illuminate\Support\Facades\Storage;
use App\Enums\FileTypes;
use App\Repositories\FilesRepository;
use Illuminate\Support\Str;
use App\Enums\FileStorageTypes;
use App\Models\User;
class OrderPdfStorage
{
    /**
     * @param array<int, array{name:string, size:int, bytes:string}> $pdfs
     */
    public function save(array $pdfs, User $user): ?Files
    {
        if (empty($pdfs)) {
            return null;
        }
        $disk = Storage::disk('s3');

        $pdf = $pdfs[0];
        if (!\is_array($pdf)) {
            return null;
        }

        $name = (string) ($pdf['name'] ?? 'attachment.pdf');
        $bytes = (string) ($pdf['bytes'] ?? '');
        if ($bytes === '') {
            return null;
        }

        $uuid = Str::uuid()->toString();
        $path = 'public/' . FileTypes::ORDER . '/' . $uuid . '.pdf';
        $disk->put($path, $bytes, ['visibility' => 'public']);

        $filesRepository = app(FilesRepository::class);
        return $filesRepository->create(
            [
                'uuid' => $uuid,
                'user_id' => $user->getId(),
                'company_id' => $user->getActiveCompanyId(),
                'name' => $name,
                'relation_type' => Orders::class,
                'type' => FileTypes::ORDER,
                'extension' => 'pdf',
                'status' => 'uploaded',
                'storage_type' => FileStorageTypes::S3,
            ]
        );
    }

    private function sanitize(string $name): string
    {
        $s = preg_replace('/[^\w\-. ]+/', '_', $name) ?? '';
        return $s !== '' ? $s : 'file';
    }
}
