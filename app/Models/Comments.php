<?php

namespace App\Models;

use App\Enums\CommentRelationTypes;
use App\Observers\CommentsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                 $id
 * @property int|null            $user_id
 * @property int|null            $relation_id
 * @property string              $relation_type
 * @property string|null         $content
 * @property \Carbon\Carbon|null $created_at
 *
 * @property User                $user
 * @property mixed               $relation
 * @property Tickets             $ticket
 * @property Orders              $order
 * @property VisitsSchedule      $visit
 * @property Files               $file
 * @property CarControls         $carControl
 */
#[ObservedBy(CommentsObserver::class)]
class Comments extends Model
{
    use HasFactory;
    use HasTimestamps;
    use SoftDeletes;

    protected $table = 'comments';
    protected $fillable
        = [
            'user_id',
            'relation_id',
            'relation_type',
            'content',
        ];
    protected $casts
        = [
            'created_at' => 'datetime:Y-m-d H:i',
        ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function relation(): MorphTo
    {
        return $this->morphTo('relation');
    }

    public function ticket(): MorphTo
    {
        return $this->morphTo(Tickets::class, 'relation');
    }

    public function order(): MorphTo
    {
        return $this->morphTo(Orders::class, 'relation');
    }

    public function visit(): MorphTo
    {
        return $this->morphTo(VisitsSchedule::class, 'relation');
    }

    public function file(): MorphTo
    {
        return $this->morphTo(Files::class, 'relation');
    }

    public function carControl(): MorphTo
    {
        return $this->morphTo(CarControls::class, 'relation');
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
     * @return Comments
     */
    public function setId(int $id): Comments
    {
        $this->id = $id;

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
     * @return Comments
     */
    public function setUserId(?int $user_id): Comments
    {
        $this->user_id = $user_id;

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
     * @return Comments
     */
    public function setRelationId(?int $relation_id): Comments
    {
        $this->relation_id = $relation_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getRelationType(): string
    {
        return $this->relation_type;
    }

    /**
     * @param string $relation_type
     *
     * @return Comments
     */
    public function setRelationType(string $relation_type): Comments
    {
        $this->relation_type = $relation_type;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string|null $content
     *
     * @return Comments
     */
    public function setContent(?string $content): Comments
    {
        $this->content = $content;

        return $this;
    }
}
