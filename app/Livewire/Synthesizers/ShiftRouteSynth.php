<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\ShiftRoutesDto;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class ShiftRouteSynth extends Synth
{
    public static $key = 'visgrproutes';

    static function match($target): bool
    {
        return $target instanceof ShiftRoutesDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'id' => $target->id,
                'shift_id' => $target->shift_id,
                'hour_start' => $target->hour_start,
                'hour_end' => $target->hour_end,
                'type' => $target->type,
                'note' => $target->note,
            ],
            []
        ];
    }

    public function hydrate($data, $meta)
    {
        $dto = new ShiftRoutesDto();
        $dto->setId(Arr::get($data, 'id'));
        $dto->setShiftId(Arr::get($data, 'visit_group_id'));
        $dto->setHourStart(Arr::get($data, 'hour_start'));
        $dto->setHourEnd(Arr::get($data, 'hour_end'));
        $dto->setType(Arr::get($data, 'type'));
        $dto->setNote(Arr::get($data, 'note'));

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
