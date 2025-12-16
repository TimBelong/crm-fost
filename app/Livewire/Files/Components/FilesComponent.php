<?php

declare(strict_types=1);

namespace App\Livewire\Files\Components;

use App\Models\Files;
use App\Services\FilesService;
use Illuminate\Support\Collection;
use Livewire\Component;
use Throwable;

abstract class FilesComponent extends Component
{
    /** @var Collection|Files[] */
    public Collection $attachments;
    /** @var array<int> */
    public array $selectedFiles = [];
    public string $zipMessage = '';
    public string $zipMessageType = '';

    protected function initializeFiles(Collection $files): void
    {
        $this->attachments = $files;
    }

    public function selectAll(): void
    {
        $this->selectedFiles = $this->attachments->pluck('id')->all();
    }

    public function clearSelection(): void
    {
        $this->selectedFiles = [];
    }

    public function toggleFileSelection(int $fileId): void
    {
        if (in_array($fileId, $this->selectedFiles, true)) {
            $this->selectedFiles = array_values(array_diff($this->selectedFiles, [$fileId]));
        } else {
            $this->selectedFiles[] = $fileId;
        }
    }

    public function refreshFiles(): void
    {
        $this->dispatch('$refresh');
    }

    public function downloadZip(): void
    {
        if (empty($this->selectedFiles)) {
            return;
        }

        try {
            /** @var FilesService $filesService */
            $filesService = app(FilesService::class);
            $zipData = $filesService->createZipArchive($this->selectedFiles);
            
            $this->redirect($zipData['url']);
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function downloadFile(int $fileId): void
    {
        try {
            $this->redirect(route('files.download', ['file' => $fileId]), navigate: false);
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    protected function addUploadedFileToCollection(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->attachments->prepend($file);
    }
} 