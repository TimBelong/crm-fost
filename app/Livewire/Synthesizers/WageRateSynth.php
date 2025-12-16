<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\WageRateDto;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class WageRateSynth extends Synth
{
    public static $key = 'wgrate';

    static function match($target): bool
    {
        return $target instanceof WageRateDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'id' => $target->id,
                'name' => $target->name,
                'amount' => $target->amount,
                'hours' => $target->hours,
            ],
            [],
        ];
    }

    public function hydrate($data, $meta)
    {
        $dto = new WageRateDto();
        $dto->setId(Arr::get($data, 'id'));
        $dto->setName(Arr::get($data, 'name'));
        $dto->setAmount(Arr::get($data, 'amount'));
        $dto->setHours(Arr::get($data, 'hours'));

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