<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use App\Observers\ClientsObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Notifications\Notifiable;

/**
 * @property int                          $id
 * @property int                          $company_id
 * @property string                       $name
 * @property string|null                  $ico
 * @property string|null                  $dic
 * @property int                          $setting_id
 * @property Carbon                       $created_at
 * @property Carbon                       $updated_at
 * @property Carbon                       $deleted_at
 *
 * @property ClientServices[]|Collection  $services
 * @property ClientBranches[]|Collection  $branches
 * @property Notifications                $notifications
 * @property ClientsSettings              $settings
 * @property Companies                    $company
 */
#[ObservedBy(ClientsObserver::class)]
class Clients extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;
    use Notifiable;

    protected $table = 'clients';
    protected $fillable
        = [
            'name',
            'company_id',
            'ico',
            'dic',
        ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(ClientServices::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(ClientBranches::class, 'client_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notifications::class);
    }

    public function settings()
    {
        return $this->hasOne(ClientsSettings::class,'client_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function setCompanyId(int $company_id): void
    {
        $this->company_id = $company_id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getIco(): ?string
    {
        return $this->ico;
    }

    public function setIco(?string $ico): Clients
    {
        $this->ico = $ico;

        return $this;
    }

    public function getDic(): ?string
    {
        return $this->dic;
    }

    public function setDic(?string $dic): Clients
    {
        $this->dic = $dic;

        return $this;
    }
}
