<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileRelationTypes;
use App\Enums\FileStorageTypes;
use App\Filters\Filterable;
use App\Observers\FilesObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Storage;

/**
 * App\Models\Files
 *
 * @property int                                                   $id
 * @property string                                                $uuid
 * @property int|null                                              $user_id
 * @property int|null                                              $company_id
 * @property int|null                                              $relation_id
 * @property string|null                                           $relation_type
 * @property string|null                                           $storage_type
 * @property string                                                $name
 * @property string                                                $type
 * @property string                                                $extension
 * @property string                                                $rotation
 * @property string                                                $status
 * @property int|null                                              $scan_attempts
 * @property int|null                                              $has_thumbnail
 * @property Carbon                                                $created_at
 * @property Carbon                                                $updated_at
 *
 * @property-read Companies                                        $company
 * @property-read User                                             $user
 * @property-read Orders                                           $order
 * @property-read VisitsSchedule                                   $visit
 * @property-read Tickets                                          $ticket
 * @property-read Shift                                            $shift
 * @property-read Employees                                        $employee
 * @property-read CarControls                                      $carControl
 * @property-read Suppliers                                        $supplier
 * @property \Illuminate\Support\Collection|\App\Models\Comments[] $comments
 * @property Orders|Tickets|CarControls|VisitsSchedule|null        $relation
 * @property Collection|AuditLogs[]                                $auditLogs
 */
#[ObservedBy(FilesObserver::class)]
class Files extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $table = 'files';
    protected $fillable
        = [
            'uuid',
            'user_id',
            'company_id',
            'relation_id',
            'relation_type',
            'name',
            'type',
            'extension',
            'status',
            'order_status',
            'rotation',
            'storage_type',
            'scan_attempts',
        ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function relation(): MorphTo
    {
        return $this->morphTo('relation');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLogs::class, 'model');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class, 'relation_id', 'id');
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'relation_id', 'id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'relation_id', 'id');
    }

    public function carControl(): BelongsTo
    {
        return $this->belongsTo(CarControls::class, 'relation_id', 'id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'relation');
    }

    public function getRelationInstance(): Orders|Tickets|CarControls|VisitsSchedule|null
    {
        return match ($this->getRelationType()) {
            FileRelationTypes::ORDER => $this->order,
            FileRelationTypes::VISIT => $this->visit,
            FileRelationTypes::TICKET => $this->ticket,
            FileRelationTypes::CAR_CONTROL => $this->carControl,
            FileRelationTypes::EMPLOYEE => $this->employee,
            FileRelationTypes::SUPPLIER => $this->supplier,
            FileRelationTypes::SHIFT => $this->shift,
            default => null,
        };
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): Files
    {
        $this->id = $id;

        return $this;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function setUuid(string $uuid): Files
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function setUserId(?int $user_id): Files
    {
        $this->user_id = $user_id;

        return $this;
    }

    public function getRotation(): string
    {
        return $this->rotation;
    }

    public function setRotation(string $rotation): Files
    {
        $this->rotation = $rotation;

        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): Files
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function getRelationId(): ?int
    {
        return $this->relation_id;
    }

    public function setRelationId(?int $relation_id): Files
    {
        $this->relation_id = $relation_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRelationType(): ?string
    {
        return $this->relation_type;
    }

    /**
     * @param string|null $relation_type
     *
     * @return Files
     */
    public function setRelationType(?string $relation_type): Files
    {
        $this->relation_type = $relation_type;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): Files
    {
        $this->name = $name;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): Files
    {
        $this->type = $type;

        return $this;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function setExtension(string $extension): Files
    {
        $this->extension = $extension;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): Files
    {
        $this->status = $status;

        return $this;
    }

    public function getUrl(): string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            return Storage::disk('s3')->url(
                'public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return Storage::url('public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension());
    }

    public function getPath(): string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            return Storage::disk('s3')->url(
                'public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return Storage::path('public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension());
    }

    public function getFullUrl(): ?string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            return Storage::disk('s3')->url(
                'public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return url('/') . $this->getUrl();
    }

    public function getFullUrlAttribute(): string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            return Storage::disk('s3')->url(
                'public/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return url('/') . $this->getUrl();
    }

    public function getThumbnailUrl(): string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            // Generate thumbnail path
            return Storage::disk('s3')->url(
                'public/thumbnails/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return Storage::url(
            'public/thumbnails/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
        );
    }

    public function getFullThumbnailUrl(): ?string
    {
        if ($this->getStorageType() === FileStorageTypes::S3) {
            return Storage::disk('s3')->url(
                'public/thumbnails/' . $this->getType() . '/' . $this->getUuid() . '.' . $this->getExtension()
            );
        }

        return url('/') . $this->getThumbnailUrl();
    }

    public function isImage(): bool
    {
        return in_array($this->extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'JPG', 'JPEG', 'PNG']);
    }

    public function isPdf(): bool
    {
        return in_array($this->extension, ['pdf', 'PDF']);
    }

    public function hasOtherType(): bool
    {
        return !$this->isPdf() && !$this->isImage();
    }

    /**
     * @return string|null
     */
    public function getStorageType(): ?string
    {
        return $this->storage_type;
    }

    /**
     * @param string|null $storage_type
     *
     * @return Files
     */
    public function setStorageType(?string $storage_type): Files
    {
        $this->storage_type = $storage_type;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getScanAttempts(): ?int
    {
        return $this->scan_attempts;
    }

    /**
     * @param int|null $scan_attempts
     *
     * @return Files
     */
    public function setScanAttempts(?int $scan_attempts): Files
    {
        $this->scan_attempts = $scan_attempts;

        return $this;
    }

    public function getHasThumbnail(): ?int
    {
        return $this->has_thumbnail;
    }

    public function setHasThumbnail(?int $has_thumbnail): Files
    {
        $this->has_thumbnail = $has_thumbnail;

        return $this;
    }

    public function hasThumbnail(): bool
    {
        return $this->has_thumbnail === 1;
    }
}
