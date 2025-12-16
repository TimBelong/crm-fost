<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller;

class BaseController extends Controller
{
    public function error(int $code, string $message, array $data = null): JsonResponse
    {
        return response()->json(
            [
                'status' => 'ERROR',
                'code' => $code,
                'message' => $message,
                'data' => $data,
            ],
            $code
        );
    }

    public function success(mixed $data = null): JsonResponse
    {
        $responseData = [
            'status' => 'OK',
            'code' => 200,
            'message' => 'Success',
            'data' => $data,
        ];

        return response()->json($responseData);
    }

    /**
     * @param LengthAwarePaginator $collection
     * @param JsonResource         $resource
     */
    public function successCollection(LengthAwarePaginator $collection, mixed $resource): JsonResponse
    {
        $responseData = [
            'status' => 'OK',
            'code' => 200,
            'message' => 'Success',
            'data' => $resource::collection($collection),
            'links' => [
                'first' => $collection->url(1),
                'last' => $collection->url($collection->lastPage()),
                'prev' => $collection->previousPageUrl(),
                'next' => $collection->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $collection->currentPage(),
                'from' => $collection->firstItem(),
                'last_page' => $collection->lastPage(),
                'links' => [
                    [
                        'url' => $collection->previousPageUrl(),
                        'label' => '&laquo; Previous',
                        'active' => $collection->currentPage() > 1,
                    ],
                    [
                        'url' => $collection->url($collection->currentPage()),
                        'label' => (string)$collection->currentPage(),
                        'active' => true,
                    ],
                    [
                        'url' => $collection->nextPageUrl(),
                        'label' => 'Next &raquo;',
                        'active' => $collection->hasMorePages(),
                    ],
                ],
                'path' => $collection->url(1),
                'per_page' => $collection->perPage(),
                'to' => $collection->lastItem(),
                'total' => $collection->total(),
            ],
        ];

        return response()->json($responseData);
    }

    public function successDelete(string $message = 'Successfully deleted.', mixed $data = null): JsonResponse
    {
        $responseData = [
            'status' => 'OK',
            'code' => 200,
            'message' => $message,
            'data' => $data,
        ];

        return response()->json($responseData);
    }
}