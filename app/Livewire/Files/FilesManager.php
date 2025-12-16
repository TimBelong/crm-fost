<?php

declare(strict_types=1);

namespace App\Livewire\Files;

use App\Livewire\Files\Components\FilesComponent;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class FilesManager extends FilesComponent
{
    public function mount(Collection $attachments): void
    {
        $this->initializeFiles($attachments);
    }

    #[On('file.attachments.uploaded')]
    public function processNewFileUpload(string $fileUuid): void 
    {
        $this->addUploadedFileToCollection($fileUuid);
    }

    public function render()
    {
        return view('livewire.files.files-manager');
    }
} 