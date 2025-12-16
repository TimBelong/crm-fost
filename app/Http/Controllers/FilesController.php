<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\FileStorageTypes;
use App\Http\Requests\Crm\UploadFilesRequest;
use App\Repositories\FilesRepository;
use App\Services\FilesService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;
use Throwable;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FilesController extends Controller
{
    public function __construct(
        protected FilesRepository $fileRepository
    ) {
    }

    public function store(Request $request): JsonResponse
    {
        $uuid = Str::uuid();
        $fileName = $uuid . '.' . $request->file('file')->extension();
        $type = $request->get('type');

        // Store the file on S3 with public visibility
        Storage::disk('s3')->putFileAs('public/' . $type, $request->file('file'), $fileName, 'public');

        // Get the full public URL
        $fileUrl = Storage::disk('s3')->url('public/' . $type . '/' . $fileName);

        $this->fileRepository->create(
            [
                'uuid' => $uuid,
                'user_id' => Auth::id(),
                'company_id' => Auth::user()->activeCompany->getId(),
                'name' => $request->file('file')->getClientOriginalName(),
                'type' => $type,
                'extension' => $request->file('file')->extension(),
                'status' => 'uploaded',
                'storage_type' => FileStorageTypes::S3,
            ]
        );

        return response()->json(
            [
                'file' => $fileUrl,
                'type' => $type,
                'name' => $fileName,
                'uuid' => $uuid,
            ]
        );
    }

    public function storePhotos(UploadFilesRequest $request): JsonResponse
    {
        $uuid = Str::uuid()->toString();
        $filename = $uuid . '.' . $request->file('file')->extension();

        // Store the original image on S3
        $storedFile = Storage::disk('s3')->putFileAs(
            'public/' . $request->getType(),
            $request->file('file'),
            $filename,
            'public'
        );

        // Generate thumbnail using Intervention Image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($request->file('file')->getRealPath());
        $image->scale(height: 300);

        $thumbnailPath = 'app/public/thumbnails/' . $request->getType() . '/' . $filename;
        Storage::disk('public')->makeDirectory('thumbnails/' . $request->getType());
        $image->save(storage_path($thumbnailPath));

        // Upload thumbnail to S3
        $savedThumbnail = Storage::disk('s3')->put(
            'public/thumbnails/' . $request->getType() . '/' . $filename,
            file_get_contents(storage_path($thumbnailPath)),
            'public'
        );

        if ($savedThumbnail === false) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Failed to upload thumbnail',
                ]
            );
        }

        // Delete local thumbnail
        Storage::delete(storage_path($thumbnailPath));

        // Get public URLs
        $fileUrl = Storage::disk('s3')->url('public/' . $request->getType() . '/' . $filename);
        $thumbnailUrl = Storage::disk('s3')->url('public/thumbnails/' . $request->getType() . '/' . $filename);

        $createdFile = $this->fileRepository->create(
            [
                'uuid' => $uuid,
                'user_id' => Auth::id(),
                'company_id' => Auth::user()->activeCompany->getId(),
                'name' => $request->file('file')->getClientOriginalName(),
                'type' => $request->getType(),
                'relation_type' => 'App\Models\\' . $request->getRelationType(),
                'relation_id' => $request->getRelationId(),
                'extension' => $request->file('file')->extension(),
                'status' => 'uploaded',
                'order_status' => $request->getOrderStatus(),
                'storage_type' => FileStorageTypes::S3,
            ]
        );

        // Get related files
        $files = $createdFile->relation?->{$request->getRelationFiles()};

        return response()->json(
            [
                'file' => $storedFile,
                'type' => $request->getType(),
                'relationId' => $request->getRelationId(),
                'relationType' => $request->getRelationType(),
                'orderStatus' => $request->getOrderStatus(),
                'thumbnailUrl' => $thumbnailUrl,
                'url' => $fileUrl,
                'sources' => $files->map(fn($file) => $file->getFullUrl()),
                'name' => $filename,
                'uuid' => $uuid,
                'html' => view('pages.apps.photos._partials.files-gallery-items', [
                    'files' => $files,
                    'type' => $request->getType(),
                    'relationId' => $request->getRelationId(),
                    'status' => $request->getOrderStatus(),
                    'thumbnailSelector' => $request->getThumbnailSelector(),
                ])->render(),
            ]
        );
    }

    public function rotation(Request $request): JsonResponse
    {
        $rotation = $request->get('rotation', 0);
        $id = $request->get('fileId', 0);
        $this->fileRepository->rotation($id, $rotation);

        return response()->json(['status' => 'success']);
    }

    public function list(Request $request, FilesRepository $filesRepository): array
    {
        $term = $request->get('q', '');
        $page = $request->get('page', 1);

        return $filesRepository->search($term, $page);
    }

    public function download(int $fileId): StreamedResponse
    {
        $file = $this->fileRepository->find($fileId);
        $fileUrl = $file->getFullUrl();

        try {
            $response = Http::withOptions([
                'stream' => true,
                'verify' => false
            ])->get($fileUrl);

            if (!$response->successful()) {
                abort(404, 'File not found');
            }

            $headers = [
                'Content-Type' => $response->header('Content-Type'),
                'Content-Length' => $response->header('Content-Length'),
                'Content-Disposition' => 'attachment; filename="' . $file->getName() . '"',
                'Cache-Control' => 'public, max-age=31536000',
                'ETag' => $response->header('ETag')
            ];

            return response()->stream(
                function () use ($response) {
                    $body = $response->getBody();
                    while (!$body->eof()) {
                        echo $body->read(1024);
                        flush();
                    }
                },
                200,
                $headers
            );

        } catch (Exception $e) {
            abort(500, $e->getMessage());
        }
    }

    public function viewMergedPdf(string $filename): Response|BinaryFileResponse
    {
        $path = storage_path('app/temp/print-orders/' . $filename);

        if (!file_exists($path) || !is_readable($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
        ]);
    }
}