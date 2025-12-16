<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int       $id
 * @property int       $order_id
 * @property int       $material_id
 *
 * @property Orders    $order
 * @property Materials $material
 */
class OrderHasMaterials extends Model
{
    use HasFactory;

    protected $table = 'order_has_materials';
    protected $fillable = ['order_id', 'material_id'];
    public $timestamps = false;

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Materials::class, 'material_id');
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
     * @return OrderHasMaterials
     */
    public function setId(int $id): OrderHasMaterials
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
     * @return OrderHasMaterials
     */
    public function setOrderId(int $order_id): OrderHasMaterials
    {
        $this->order_id = $order_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getMaterialId(): int
    {
        return $this->material_id;
    }

    /**
     * @param int $material_id
     *
     * @return OrderHasMaterials
     */
    public function setMaterialId(int $material_id): OrderHasMaterials
    {
        $this->material_id = $material_id;

        return $this;
    }
}
