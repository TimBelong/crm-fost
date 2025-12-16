<?php

namespace App\Livewire\Comments;

use App\Models\Comments;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;

class Modal extends CommentsComponent
{
    #[On('modal.comments.open')]
    public function openModal(int $record_id, string $record_instance): void
    {
        $this->record_id = $record_id;
        $this->record_instance = $record_instance;
        $this->comments = Comments::where('relation_id', $record_id)
            ->where('relation_type', 'App\Models\\' . $record_instance)
            ->get();
    }

    #[On('modal.comments.close')]
    public function closeModal(): void
    {
        $this->record_id = null;
        $this->record_instance = null;
        $this->comments = null;
    }

    public function modalConfirmDelete(int $commentId): void
    {
        $this->confirmDelete($commentId, 'modal');
    }

    #[On('comments.modal.delete-confirmed')]
    public function modalDeleteConfirmed()
    {
        $this->deleteConfirmed();
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('livewire.comments.modal');
    }
}