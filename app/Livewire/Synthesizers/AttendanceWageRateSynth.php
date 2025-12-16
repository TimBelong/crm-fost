<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\AttendanceWageRatesDto;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class AttendanceWageRateSynth extends Synth
{
    public static $key = 'attwgrate';

    static function match($target): bool
    {
        return $target instanceof AttendanceWageRatesDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'employee_id' => $target->employee_id,
                'visit_type_id' => $target->visit_type_id,
                'amount' => $target->amount,
            ],
            [],
        ];
    }

    public function hydrate($data, $meta)
    {
        $dto = new AttendanceWageRatesDto();
        $dto->setEmployeeId(Arr::get($data, 'employee_id'));
        $dto->setVisitTypeId(Arr::get($data, 'visit_type_id'));
        $dto->setAmount(Arr::get($data, 'amount'));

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

