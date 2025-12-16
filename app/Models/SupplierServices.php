<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int       $id
 * @property string    $supplier_id
 * @property string    $service_id
 *
 * @property Suppliers $supplier
 * @property Services  $service
 */
class SupplierServices extends Model
{
    use HasFactory;

    protected $table = 'supplier_services';
    protected $fillable
        = [
            'supplier_id',
            'service_id',
        ];

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function getSupplierId(): string
    {
        return $this->supplier_id;
    }

    public function setSupplierId(string $supplier_id): void
    {
        $this->supplier_id = $supplier_id;
    }

    public function getServiceId(): string
    {
        return $this->service_id;
    }

    public function setServiceId(string $service_id): void
    {
        $this->service_id = $service_id;
    }
}
