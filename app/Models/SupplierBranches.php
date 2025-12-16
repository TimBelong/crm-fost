<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int     $id
 * @property string  $supplier_id
 * @property string  $name
 *
 * @property Clients $supplier
 */
class SupplierBranches extends Model
{
    use HasFactory;

    protected $table = 'supplier_branches';
    protected $fillable
        = [
            'supplier_id',
            'name',
        ];

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }
}
