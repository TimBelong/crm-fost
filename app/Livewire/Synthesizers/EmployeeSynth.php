<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\EmployeesDto;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class EmployeeSynth extends Synth
{
    public static $key = 'empldto';

    static function match($target): bool
    {
        return $target instanceof EmployeesDto;
    }

    public function dehydrate($target)
    {
        return [
            [
                'id' => $target->id,
                'first_name' => $target->first_name,
                'last_name' => $target->last_name,
                'id_document' => $target->id_document,
            ], []];
    }

    public function hydrate($data, $meta)
    {
        $dto = new EmployeesDto();
        $dto->setId(Arr::get($data, 'id'));
        $dto->setFirstName(Arr::get($data, 'first_name'));
        $dto->setLastName(Arr::get($data, 'last_name'));
        $dto->setIdDocument(Arr::get($data, 'id_document'));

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