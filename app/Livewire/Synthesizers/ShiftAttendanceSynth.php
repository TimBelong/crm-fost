<?php

namespace App\Livewire\Synthesizers;

use App\DataObjects\EmployeesDto;
use App\DataObjects\ShiftAttendanceDto;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Livewire\Mechanisms\HandleComponents\Synthesizers\Synth;

class ShiftAttendanceSynth extends Synth
{
    public static $key = 'visitattdto';

    static function match($target): bool
    {
        return $target instanceof ShiftAttendanceDto;
    }

    public function dehydrate(ShiftAttendanceDto $target)
    {
        return [
            [
                'id' => $target->id,
                'shift_id' => $target->shift_id,
                'employee_id' => $target->employee_id,
                'from' => $target->from,
                'to' => $target->to,
                'hours' => $target->hours,
                'total' => $target->total,
                'paid' => $target->paid?->toDateTimeString(),
                'absence' => $target->absence,
                'note' => $target->note,
                'employee' => $target->employee ? $target->employee->toArray() : null,
                'manual_time' => $target->manual_time,
            ], []
        ];
    }

    public function hydrate($data, $meta)
    {
        $dto = new ShiftAttendanceDto();
        $dto->setId(Arr::get($data, 'id'));
        $dto->setShiftId(Arr::get($data, 'visit_group_id'));
        $dto->setEmployeeId(Arr::get($data, 'employee_id'));
        $dto->setFrom(Arr::get($data, 'from'));
        $dto->setTo(Arr::get($data, 'to'));
        $dto->setHours(Arr::get($data, 'hours'));
        $dto->setTotal(Arr::get($data, 'total'));
        $dto->setAbsence(Arr::get($data, 'absence'));
        $dto->setPaid(Arr::has($data, 'paid') && Arr::get($data, 'paid') !== null ? Carbon::parse(Arr::get($data, 'paid')) : null);
        $dto->setNote(Arr::get($data, 'note'));
        $employeeData = Arr::get($data, 'employee', []);
        $dto->setEmployee($employeeData ? new EmployeesDto(...(array) $employeeData) : null);
        $dto->setManualTime((bool) Arr::get($data, 'manual_time', false));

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