<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\InvoiceItemDto;
use App\DataObjects\WageRateDto;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class InvoiceItemSynth extends Synth
{
    public static $key = 'invcitm';

    static function match($target): bool
    {
        return $target instanceof InvoiceItemDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'id' => $target->id,
                'visit_date_id' => $target->visit_date_id,
                'date' => $target->date,
                'workers_qty' => $target->workers_qty,
                'total_work_amount' => $target->total_work_amount,
                'transportation_id' => $target->transportation_id,
                'transportation_rate' => $target->transportation_rate,
                'warehouse' => $target->warehouse,
                'discount_availability' => $target->discount_availability,
                'discount' => $target->discount,
                'wage_rates' => $target->wage_rates?->toArray() ?? [],
            ],
            [],
        ];
    }

    public function hydrate($data, $meta)
    {
        $dto = new InvoiceItemDto();
        $dto->setId(Arr::get($data, 'id'));
        $dto->setVisitDateId(Arr::get($data, 'visit_date_id'));
        $dto->setDate(Arr::get($data, 'date') ? Carbon::parse(Arr::get($data, 'date')) : null);
        $dto->setWorkersQty(Arr::get($data, 'workers_qty'));
        $dto->setTotalWorkAmount(Arr::get($data, 'total_work_amount')); // FIX: Restore total_work_amount!
        $dto->setTransportationId(Arr::get($data, 'transportation_id'));
        $dto->setTransportationRate(Arr::get($data, 'transportation_rate'));
        $dto->setWarehouse(Arr::get($data, 'warehouse'));
        $dto->setDiscountAvailability(Arr::get($data, 'discount_availability'));
        $dto->setDiscount(Arr::get($data, 'discount'));
        $wageRates = collect(Arr::get($data, 'wage_rates', []))
            ->map(function ($wageRate) {
                return $wageRate;
            });
        $dto->setWageRates($wageRates->toArray());

        return $dto;
    }

    public function get(&$target, $key)
    {
        return $target->{$key};
    }

    public function set(&$target, $key, $value)
    {
        $target->{$key} = $value;
    }
}