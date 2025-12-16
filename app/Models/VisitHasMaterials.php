<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int            $id
 * @property int            $visit_id
 * @property int            $material_id
 *
 * @property VisitsSchedule $visit
 * @property Materials      $material
 */
class VisitHasMaterials extends Model
{
    use HasFactory;

    protected $table = 'visit_has_materials';
    protected $fillable = ['visit_id', 'material_id'];
    public $timestamps = false;

    public function order(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'visit_id');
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
     * @return VisitHasMaterials
     */
    public function setId(int $id): VisitHasMaterials
    {
        $this->id = $id;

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
     * @return VisitHasMaterials
     */
    public function setVisitId(int $visit_id): VisitHasMaterials
    {
        $this->visit_id = $visit_id;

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
     * @return VisitHasMaterials
     */
    public function setMaterialId(int $material_id): VisitHasMaterials
    {
        $this->material_id = $material_id;

        return $this;
    }
}
