<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int      $id
 * @property string   $client_id
 * @property string   $service_id
 *
 * @property Clients  $client
 * @property Services $service
 */
class ClientServices extends Model
{
    use HasFactory;

    protected $table = 'client_services';

    protected $fillable = [
        'client_id',
        'service_id',
    ];

    public function client()
    {
        return $this->belongsTo(Clients::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class);
    }

    public function getClientId(): string
    {
        return $this->client_id;
    }

    public function setClientId(string $client_id): ClientServices
    {
        $this->client_id = $client_id;

        return $this;
    }

    public function getServiceId(): string
    {
        return $this->service_id;
    }

    public function setServiceId(string $service_id): ClientServices
    {
        $this->service_id = $service_id;

        return $this;
    }
}
