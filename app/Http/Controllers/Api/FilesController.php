<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Filters\Api\FilesFilters;
use App\Http\Requests\Api\Files\CommentRequest;
use App\Http\Requests\Api\Files\SendRequest;
use App\Http\Resources\FileResource;
use App\Models\Comments;
use App\Models\Files;
use App\Repositories\CommentsRepository;
use App\Repositories\FilesRepository;
use App\Services\FilesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Throwable;

class FilesController extends BaseController
{
    public function __construct(
        protected FilesRepository $filesRepository,
        protected CommentsRepository $commentsRepository
    ) {
    }

    public function list(
        FilesFilters $filters,
        FilesRepository $filesRepository
    ): JsonResponse|AnonymousResourceCollection {
        return $this->successCollection($filesRepository->filteredAll($filters), FileResource::class);
    }

    public function send(
        SendRequest $request,
        FilesService $filesService
    ): JsonResponse {
        try {
            $result = $filesService->storeFiles(
                relationId:   $request->getRelationId(),
                relationType: $request->getRelationType(),
                status:       $request->getStatus(),
                fileType:     $request->getFileType(),
                filesList:    $request->getFilesList(),
                date:         $request->getDate()
            );

            if ($result['upload_status'] === 'failed') {
                return $this->error(400, __('Some files are not stored'), $result['failed_files']);
            }
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        return $this->success($result);
    }

    public function comment(CommentRequest $request): JsonResponse
    {
        try {
            $file = $this->filesRepository->find($request->getFileId());

            if ($file instanceof Files === false) {
                return $this->error(404, __('File not found'));
            }

            $this->commentsRepository->create(
                [
                    'relation_id' => $request->getFileId(),
                    'relation_type' => Files::class,
                    'content' => $request->getComment(),
                    'user_id' => Auth::user()?->getId() ?? null,
                ]
            );
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        return $this->success(
            [
                'id' => $file->getId(),
                'comments' => $file->comments->map(
                    fn(Comments $comment) => [
                        'id' => $comment->getId(),
                        'comment' => $comment->content,
                        'created_at' => $comment->created_at,
                    ]
                ),
            ]
        );
    }

    public function delete(
        int $id,
        FilesRepository $filesRepository
    ): JsonResponse {
        try {
            $file = $filesRepository->find($id);
            if ($file instanceof Files === false) {
                return $this->error(404, __('File not found'));
            }

            $filesRepository->delete($id);

            return $this->success();
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }
    }
}