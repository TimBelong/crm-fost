<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int                $id
 * @property int                $company_id
 * @property string             $name
 *
 * @property Carbon             $created_at
 * @property Carbon             $updated_at
 *
 * @property Companies          $company
 * @property SupplierServices[] $services
 * @property Suppliers          $supplier
 * @property SupplierBranches[] $branches
 *
 */
class Services extends Model
{
    use HasFactory;

    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'services';
    protected $fillable
        = [
            'name',
            'company_id',
        ];

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function setCompanyId(int $company_id): void
    {
        $this->company_id = $company_id;
    }


    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class, 'company_id');
    }

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Suppliers::class,
            table:           'supplier_services',
            foreignPivotKey: 'supplier_id',
            relatedPivotKey: 'supplier_id'
        );
    }
}
