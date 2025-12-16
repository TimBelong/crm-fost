<?php

declare(strict_types=1);

namespace App\Livewire\Files;

use App\Livewire\Files\Components\FilesComponent;
use App\Models\Orders;
use Illuminate\Support\Collection;

class VideoGallery extends FilesComponent
{
    public string $type;
    public int $relationId;
    public ?Orders $order = null;

    protected $listeners = ['video-deleted' => 'refreshVideos'];

    public function mount(
        string $type,
        int $relationId,
        ?Orders $order = null
    ): void {
        $this->type = $type;
        $this->relationId = $relationId;
        $this->order = $order;
        
        $videos = $this->getAllVideos();
        $this->initializeFiles($videos);
    }

    private function getAllVideos(): Collection
    {
        if (!$this->order) {
            return collect();
        }

        return $this->order->visitVideos()->get();
    }

    public function refreshVideos(): void
    {
        $videos = $this->getAllVideos();
        $this->initializeFiles($videos);
    }

    public function render()
    {
        return view('livewire.files.video-gallery');
    }
} 