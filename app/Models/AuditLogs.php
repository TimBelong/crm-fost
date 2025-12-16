<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\AuditLogs
 *
 * @property int                      $id
 * @property int|null                 $model_id
 * @property string|null              $model_type
 * @property string|null              $attribute
 * @property string|null              $original_value
 * @property string|null              $new_value
 * @property string|null              $relation
 * @property int|null                 $relation_id
 * @property string|null              $action
 * @property int|null                 $user_id
 * @property string|null              $ip_address
 * @property array|null               $message
 * @property string|null              $formatted_message
 * @property Carbon|null              $created_at
 * @property Carbon|null              $updated_at
 * @property-read User|null           $user
 * @property-read Tickets|Orders|null $model
 *
 */
class AuditLogs extends Model
{
    use HasFactory;

    protected $fillable
        = [
            'model_type',
            'model_id',
            'attribute',
            'original_value',
            'new_value',
            'relation',
            'relation_id',
            'action',
            'user_id',
            'ip_address',
            'message',
        ];
    protected $table = 'audit_logs';
    protected $casts
        = [
            'message' => 'array',
        ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function model(): MorphTo
    {
        return $this->morphTo('model');
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     *
     * @return AuditLogs
     */
    public function setId(int $id): AuditLogs
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getModelId(): ?int
    {
        return $this->model_id;
    }

    /**
     * @param int|null $model_id
     *
     * @return AuditLogs
     */
    public function setModelId(?int $model_id): AuditLogs
    {
        $this->model_id = $model_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getModelType(): ?string
    {
        return $this->model_type;
    }

    /**
     * @param string|null $model_type
     *
     * @return AuditLogs
     */
    public function setModelType(?string $model_type): AuditLogs
    {
        $this->model_type = $model_type;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getOriginalValue(): ?string
    {
        return $this->original_value;
    }

    /**
     * @param string|null $original_value
     *
     * @return AuditLogs
     */
    public function setOriginalValue(?string $original_value): AuditLogs
    {
        $this->original_value = $original_value;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getNewValue(): ?string
    {
        return $this->new_value;
    }

    /**
     * @param string|null $new_value
     *
     * @return AuditLogs
     */
    public function setNewValue(?string $new_value): AuditLogs
    {
        $this->new_value = $new_value;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getRelationId(): ?int
    {
        return $this->relation_id;
    }

    /**
     * @param int|null $relation_id
     *
     * @return AuditLogs
     */
    public function setRelationId(?int $relation_id): AuditLogs
    {
        $this->relation_id = $relation_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getAction(): ?string
    {
        return $this->action;
    }

    /**
     * @param string|null $action
     *
     * @return AuditLogs
     */
    public function setAction(?string $action): AuditLogs
    {
        $this->action = $action;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    /**
     * @param int|null $user_id
     *
     * @return AuditLogs
     */
    public function setUserId(?int $user_id): AuditLogs
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getIpAddress(): ?string
    {
        return $this->ip_address;
    }

    /**
     * @param string|null $ip_address
     *
     * @return AuditLogs
     */
    public function setIpAddress(?string $ip_address): AuditLogs
    {
        $this->ip_address = $ip_address;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getMessage(): ?array
    {
        return $this->message;
    }

    /**
     * @param array|null $message
     *
     * @return AuditLogs
     */
    public function setMessage(?array $message): AuditLogs
    {
        $this->message = $message;

        return $this;
    }

    public function getFormattedMessageAttribute(): \Illuminate\Foundation\Application|array|string|Translator|Application|null
    {
        return __($this->message[0], $this->message[1] ?? []);
    }
}
