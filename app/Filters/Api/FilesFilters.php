<?php

namespace App\Filters\Api;

use App\Enums\FileRelationTypes;
use App\Filters\QueryFilters;
use App\Enums\FileFormats;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class FilesFilters extends QueryFilters
{
    private ?string $forcedFileFormat = null;

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function setFileFormat(string $fileFormat): self
    {
        $this->forcedFileFormat = $fileFormat;

        return $this;
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = parent::apply($builder);

        if ($this->forcedFileFormat) {
            $this->applyFileFormatFilter($this->forcedFileFormat);
        }

        return $this->builder;
    }

    private function applyFileFormatFilter(string $fileFormat): void
    {
        if ($fileFormat === FileFormats::PHOTOS) {
            $this->builder->whereIn(
                'files.extension',
                ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'JPG', 'JPEG', 'PNG']
            );
        }

        if ($fileFormat === FileFormats::VIDEOS) {
            $this->builder->whereIn('files.extension', ['mp4', 'MP4']);
        }
    }

    public function format(?string $format = null): Builder
    {
        if (empty($format)) {
            return $this->builder;
        }

        $this->applyFileFormatFilter($format);

        return $this->builder;
    }

    public function relationType(?string $relationType = null)
    {
        if (empty($relationType)) {
            return $this->builder;
        }

        $relationClass = FileRelationTypes::getClassByRelationType($relationType);

        if (!$relationClass) {
            return $this->builder;
        }

        return $this->builder->where('files.relation_type', $relationClass);
    }

    public function relationId(?int $relationId = null)
    {
        if (empty($relationId)) {
            return $this->builder;
        }

        return $this->builder->where('files.relation_id', $relationId);
    }
}