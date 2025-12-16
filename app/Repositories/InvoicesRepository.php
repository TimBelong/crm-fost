<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DataObjects\MaterialItemDto;
use App\Enums\FileRelationTypes;
use App\Models\Invoices;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class InvoicesRepository extends AbstractRepository
{
    public function find($id): Model|Collection|Invoices|array|null
    {
        return Invoices::find($id);
    }

    public function createWithRelations(
        array $attributes,
        array $ordersId = [],
        array|\Illuminate\Support\Collection|null $materials = [],
        array|\Illuminate\Support\Collection|null $attachments = [],
    ): Model|Invoices {
        /** @var Invoices $invoice */
        $invoice = Invoices::create($attributes);

        if (!empty($ordersId)) {
            $invoice->orders()->sync(Arr::pluck($ordersId, 'id'));
        }

        if (!empty($materials)) {
            $invoice->materials()->sync($materials->mapWithKeys(fn(MaterialItemDto $material) => [
                $material->getId() => [
                    'quantity' => $material->getQuantity(),
                    'total_price' => $material->getTotalPrice(),
                ],
            ])->toArray());
        }

        if (!empty($attachments)) {
            foreach ($attachments as $attachment) {
                $attachment->setRelationId($invoice->getId());
                $attachment->setRelationType(FileRelationTypes::INVOICE);
                $attachment->save();
            }
        }

        return $invoice;
    }

    public function updateWithRelations(
        int $invoiceId,
        array $attributes,
        ?array $ordersId = [],
        array|\Illuminate\Support\Collection|null $materials = [],
        array|\Illuminate\Support\Collection|null $attachments = [],
    ): Model|Invoices {
        /** @var Invoices $invoice */
        $invoice = Invoices::find($invoiceId);
        $invoice->update($attributes);

        if (!empty($ordersId)) {
            $invoice->orders()->sync(Arr::pluck($ordersId, 'id'));
        }

        if (!empty($materials)) {
            $invoice->materials()->sync($materials->mapWithKeys(fn(MaterialItemDto $material) => [
                $material->getId() => [
                    'quantity' => $material->getQuantity(),
                    'total_price' => $material->getTotalPrice(),
                ],
            ])->toArray());
        }

        if (!empty($this->attachments)) {
            foreach ($this->attachments as $attachment) {
                $attachment->setRelationId($invoice->getId());
                $attachment->setRelationType(FileRelationTypes::INVOICE);
                $attachment->save();
            }
        }

        return $invoice;
    }

    public function all(): Collection|array
    {
        return Invoices::all();
    }

    public function create($attributes): Model
    {
        return Invoices::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Invoices::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Invoices::find($id)->delete();
    }
}