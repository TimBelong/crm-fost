<?php

namespace App\Livewire\Orders;

use App\Repositories\OrdersRepository;
use Livewire\Component;

class NoteInputComponent extends Component
{
    public string|null $noteValue = '';
    public array $suggestions = [];
    protected ?OrdersRepository $ordersRepository = null;

    public function __construct()
    {
        $this->ordersRepository = app(OrdersRepository::class);
    }

    public function mount($initialValue = '')
    {
        $this->noteValue = $initialValue ?? '';
    }

    public function updatedNoteValue()
    {
        $this->searchNotes();
        $this->dispatch('note-selected', noteValue: $this->noteValue);
    }

    public function searchNotes()
    {
        $this->suggestions = $this->ordersRepository->searchPopularNotes($this->noteValue ?? '');
    }

    public function clearSuggestions()
    {
        $this->suggestions = [];
    }

    public function render()
    {
        return view('pages.orders.livewire._partials.note-input-component');
    }
}