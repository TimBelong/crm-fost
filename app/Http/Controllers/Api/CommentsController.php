<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Factory\CommentsFactory;
use App\Http\Requests\Api\Files\CommentRequest;
use App\Models\Comments;
use App\Repositories\CommentsRepository;
use App\Repositories\FilesRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Throwable;

class CommentsController extends BaseController
{
    public function __construct(
        protected FilesRepository $filesRepository,
        protected CommentsRepository $commentsRepository,
        protected CommentsFactory $commentsFactory
    ) {
    }

    public function create(CommentRequest $request): JsonResponse
    {
        try {
            $repository = $this->commentsFactory->build($request->getRelationType());

            $relationId = $request->getRelationId();
            $relationType = $request->getRelationType();
            $comment = $request->getComment();
            $model = $repository->find($relationId);

            if ($model instanceof Model === false) {
                return $this->error(404, __('Relation not found'));
            }

            $this->commentsRepository->create(
                [
                    'relation_id' => $relationId,
                    'relation_type' => 'App\Models\\' . $relationType,
                    'content' => $comment,
                    'user_id' => Auth::user()?->getId() ?? null,
                ]
            );
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        return $this->success(
            [
                'id' => $model->id,
                'comments' => $model->comments->map(
                    fn(Comments $comment) => [
                        'id' => $comment->getId(),
                        'comment' => $comment->content,
                        'created_at' => $comment->created_at,
                    ]
                ),
            ]
        );
    }
}