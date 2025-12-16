<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int            $id
 * @property int            $order_id
 * @property int            $visit_id
 *
 * @property Orders         $order
 * @property VisitsSchedule $visit
 */
class OrderHasVisits extends Model
{
    use HasFactory;

    protected $table = 'order_has_visits';
    protected $fillable = ['order_id', 'visit_id'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'visit_id');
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
     * @return OrderHasVisits
     */
    public function setId(int $id): OrderHasVisits
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getOrderId(): int
    {
        return $this->order_id;
    }

    /**
     * @param int $order_id
     *
     * @return OrderHasVisits
     */
    public function setOrderId(int $order_id): OrderHasVisits
    {
        $this->order_id = $order_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getVisitId(): int
    {
        return $this->visit_id;
    }

    /**
     * @param int $visit_id
     *
     * @return OrderHasVisits
     */
    public function setVisitId(int $visit_id): OrderHasVisits
    {
        $this->visit_id = $visit_id;

        return $this;
    }
}
