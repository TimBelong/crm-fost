<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\MaterialItemDto;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class MaterialItemSynth extends Synth
{
    public static $key = 'matrlitm';

    static function match($target): bool
    {
        return $target instanceof MaterialItemDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'id' => $target->id,
                'name' => $target->name,
                'quantity' => $target->quantity,
                'package_size' => $target->package_size,
                'package_price' => $target->package_price,
            ], []];
    }

    public function hydrate($data, $meta)
    {
        $dto = new MaterialItemDto(
            Arr::get($data, 'id'),
            Arr::get($data, 'name'),
            Arr::get($data, 'quantity'),
            Arr::get($data, 'package_size'),
            Arr::get($data, 'package_price'),
        );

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