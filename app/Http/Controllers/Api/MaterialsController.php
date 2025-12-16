<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Filters\Api\MaterialFilters;
use App\Http\Requests\Api\Materials\CreateRequest;
use App\Http\Resources\MaterialResource;
use App\Models\Materials;
use App\Repositories\MaterialsRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;

class MaterialsController extends BaseController
{
    public function list(
        MaterialFilters $filters,
        MaterialsRepository $repository
    ): JsonResponse|AnonymousResourceCollection {
        return $this->successCollection($repository->filteredAll($filters), MaterialResource::class);
    }

    public function store(
        CreateRequest $request,
        MaterialsRepository $repository,
    ): JsonResponse {
        try {
            $materialName = strtolower(trim($request->getName()));

            $material = $repository->findByName($materialName);

            if ($material instanceof Materials === false) {
                $material = $repository->create(
                    [
                        'name' => $materialName,
                        'package_size' => $request->getPackageSize(),
                        'package_price' => $request->getPackagePrice(),
                        'package_absolut_size' => $request->getPackageAbsoluteSize(),
                        'package_absolut_price' => $request->getPackageAbsolutePrice(),
                    ]
                );
            }
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        return $this->success(new MaterialResource($material));
    }
}