<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Files;
use App\Models\Suppliers;
use App\Repositories\FilesRepository;
use App\Repositories\SuppliersRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class SupplierService
{
    public function __construct(
        protected SuppliersRepository $suppliersRepository,
        protected FilesRepository $filesRepository
    ) {
    }

    public function create(
        array $params,
        ?array $activitiesId = [],
        ?Files $contractFile = null,
        ?Files $priceListFile = null,
        array|Collection|null $attachments = []
    ): ?Suppliers {
        $supplier = $this->suppliersRepository->create($params);

        $this->saveRelations(
            $supplier,
            $activitiesId,
            $contractFile,
            $priceListFile,
            $attachments
        );

        return $supplier;
    }

    public function update(
        Suppliers $supplier,
        array $params,
        ?array $activitiesId = [],
        ?Files $contractFile = null,
        ?Files $priceListFile = null,
        array|Collection|null $attachments = []
    ): bool {
        $supplier->update($params);

        $this->saveRelations(
            $supplier,
            $activitiesId,
            $contractFile,
            $priceListFile,
            $attachments
        );

        $supplier->load(['activities', 'contractfile', 'pricelistfile', 'attachments']);

        return true;
    }

    private function saveRelations(
        Suppliers $supplier,
        ?array $activitiesId = [],
        ?Files $contractFile = null,
        ?Files $priceListFile = null,
        array|Collection|null $attachments = []
    ): void {
        if (!empty($activitiesId)) {
            $supplier->activities()->sync(Arr::pluck($activitiesId, 'id'));
        }

        if ($contractFile) {
            $this->filesRepository->attachFileToModel($contractFile, $supplier->getId(), Suppliers::class);
        }

        if ($priceListFile) {
            $this->filesRepository->attachFileToModel($priceListFile, $supplier->getId(), Suppliers::class);
        }

        if (!empty($attachments)) {
            foreach ($attachments as $attachment) {
                $this->filesRepository->attachFileToModel($attachment, $supplier->getId(), Suppliers::class);
            }
        }
    }
}