<?php

namespace App\Livewire\CalendarHolidays;

use App\Models\CalendarHoliday;
use Livewire\Component;
use Livewire\WithPagination;

class CalendarHolidaysComponent extends Component
{
    use WithPagination;

    public $holiday_date = '';
    public $name = '';
    public $is_active = true;
    public $editingId = null;

    protected $rules = [
        'holiday_date' => 'required|date',
        'name' => 'required|string|max:255',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->holiday_date = '';
        $this->name = '';
        $this->is_active = true;
        $this->editingId = null;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $holiday = CalendarHoliday::findOrFail($this->editingId);
            $holiday->update([
                'holiday_date' => $this->holiday_date,
                'name' => $this->name,
                'is_active' => $this->is_active,
            ]);
            session()->flash('message', 'Holiday updated successfully.');
        } else {
            CalendarHoliday::create([
                'holiday_date' => $this->holiday_date,
                'name' => $this->name,
                'is_active' => $this->is_active,
            ]);
            session()->flash('message', 'Holiday created successfully.');
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $holiday = CalendarHoliday::findOrFail($id);
        $this->editingId = $id;
        $this->holiday_date = $holiday->holiday_date->format('Y-m-d');
        $this->name = $holiday->name;
        $this->is_active = $holiday->is_active;
    }

    public function delete($id)
    {
        CalendarHoliday::findOrFail($id)->delete();
        session()->flash('message', 'Holiday deleted successfully.');
    }

    public function render()
    {
        $holidays = CalendarHoliday::orderBy('holiday_date')->paginate(10);
        
        return view('livewire.calendar-holidays.calendar-holidays-component', [
            'holidays' => $holidays,
        ]);
    }
}
