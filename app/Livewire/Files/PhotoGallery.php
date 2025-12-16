<?php

declare(strict_types=1);

namespace App\Livewire\Files;

use App\Livewire\Files\Components\FilesComponent;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class PhotoGallery extends FilesComponent
{
    public string $thumbnailSelector;
    public string $type;
    public string $status;
    public int $relationId;

    public function mount(
        Collection $photos,
        string $type,
        string $status,
        int $relationId
    ): void {
        $this->initializeFiles($photos);
        $this->type = $type;
        $this->status = $status;
        $this->relationId = $relationId;
    }

    #[On('photo.uploaded')]
    public function processNewPhotoUpload(string $fileUuid, string $type, string $status, int $relationId): void
    {
        if ($this->type !== $type || $this->status !== $status || $this->relationId !== $relationId) {
            return;
        }

        $this->addUploadedFileToCollection($fileUuid);
    }

    public function render()
    {
        return view('livewire.files.photo-gallery');
    }

    #[On('photo-deleted')]
    public function refreshPhotos($photoId = null): void
    {
        if ($photoId) {
            $this->attachments = $this->attachments->filter(function($photo) use ($photoId) {
                return $photo->getId() != $photoId;
            });
        }
    }
}