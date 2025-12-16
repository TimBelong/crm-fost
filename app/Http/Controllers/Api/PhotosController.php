<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\FileRelationTypes;
use App\Enums\FileTypes;
use App\Filters\Api\FilesFilters;
use App\Http\Requests\Api\Photos\CommentRequest;
use App\Http\Requests\Api\Photos\SendRequest;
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

class PhotosController extends BaseController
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
        $result = [];

        try {
            if (!empty($request->getOrderId())) {
                $result = $filesService->storeFiles(
                    relationId:   $request->getOrderId(),
                    relationType: FileRelationTypes::ORDER,
                    status:       $request->getStatus(),
                    fileType:     FileTypes::ORDER_VISIT,
                    filesList:    $request->getPhotos(),
                    date:         $request->getDate()
                );
            }

            if (!empty($request->getVisitId())) {
                $result = $filesService->storeFiles(
                    relationId:   $request->getVisitId(),
                    relationType: FileRelationTypes::VISIT,
                    status:       $request->getStatus(),
                    fileType:     FileTypes::VISIT,
                    filesList:    $request->getPhotos(),
                    date:         $request->getDate()
                );
            }

            if (!empty($request->getCarControlId())) {
                $result = $filesService->storeFiles(
                    relationId:   $request->getCarControlId(),
                    relationType: FileRelationTypes::CAR_CONTROL,
                    status:       $request->getStatus(),
                    fileType:     FileTypes::CAR_CONTROL,
                    filesList:    $request->getPhotos(),
                    date:         $request->getDate()
                );
            }

            if (!empty($result['upload_status'] === 'failed')) {
                return $this->error(400, __('Some photos are not stored'), $result['failed_photos']);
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
                return $this->error(404, __('Photo not found'));
            }

            $filesRepository->delete($id);

            return $this->success();
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }
    }
}