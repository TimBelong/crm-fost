<?php

namespace App\Livewire\Comments;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;

class Section extends CommentsComponent
{
    public function mount(?int $recordId, string $recordInstance): void
    {
        $this->setRecordId($recordId);
        $this->setRecordInstance($recordInstance);

        if (!empty($recordId) && !empty($recordInstance)) {
            $this->setComments($this->commentsRepository->findByModelInstance($this->getRecordId(), $this->getRecordInstance()));
        }
    }

    public function sectionConfirmDelete(int $commentId): void
    {
        $this->confirmDelete($commentId, 'section');
    }

    #[On('comments.section.delete-confirmed')]
    public function sectionDeleteConfirmed()
    {
        $this->deleteConfirmed();
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('livewire.comments.section');
    }
}