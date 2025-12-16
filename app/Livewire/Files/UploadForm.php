<?php

declare(strict_types=1);

namespace App\Livewire\Files;

use App\Models\Files;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class UploadForm extends Component
{
    public ?string $relationId = null;
    public ?string $relationType = null;
    public ?string $fileType = null;
    public ?string $orderStatus = null;
    public ?string $relationFiles = null;
    public ?string $thumbnailSelector = null;
    public ?string $container = null;
    /**
     * @var Collection|Files[]|null
     */
    public ?Collection $files = null;
    
    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('livewire.files.upload-form');
    }

    /**
     * @return string|null
     */
    public function getRelationId(): ?string
    {
        return $this->relationId;
    }

    /**
     * @param string|null $relationId
     *
     * @return UploadForm
     */
    public function setRelationId(?string $relationId): UploadForm
    {
        $this->relationId = $relationId;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRelationType(): ?string
    {
        return $this->relationType;
    }

    /**
     * @param string|null $relationType
     *
     * @return UploadForm
     */
    public function setRelationType(?string $relationType): UploadForm
    {
        $this->relationType = $relationType;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFileType(): ?string
    {
        return $this->fileType;
    }

    /**
     * @param string|null $fileType
     *
     * @return UploadForm
     */
    public function setFileType(?string $fileType): UploadForm
    {
        $this->fileType = $fileType;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getOrderStatus(): ?string
    {
        return $this->orderStatus;
    }

    /**
     * @return string|null
     */
    public function getContainer(): ?string
    {
        return $this->container;
    }

    /**
     * @return string|null
     */
    public function getRelationFiles(): ?string
    {
        return $this->relationFiles;
    }

    /**
     * @param string|null $relationFiles
     *
     * @return UploadForm
     */
    public function setRelationFiles(?string $relationFiles): UploadForm
    {
        $this->relationFiles = $relationFiles;

        return $this;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection|null
     */
    public function getFiles(): ?Collection
    {
        return $this->files;
    }

    /**
     * @param \Illuminate\Database\Eloquent\Collection|null $files
     *
     * @return UploadForm
     */
    public function setFiles(?Collection $files): UploadForm
    {
        $this->files = $files;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getThumbnailSelector(): ?string
    {
        return $this->thumbnailSelector;
    }

    /**
     * @param string|null $thumbnailSelector
     *
     * @return UploadForm
     */
    public function setThumbnailSelector(?string $thumbnailSelector): UploadForm
    {
        $this->thumbnailSelector = $thumbnailSelector;

        return $this;
    }
}