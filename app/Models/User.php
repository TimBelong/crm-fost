<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int                           $id
 * @property string|null                   $name
 * @property string|null                   $email
 * @property int|null                      $active_company_id
 * @property string|null                   $company_code
 * @property string|null                   $profile_photo_url
 * @property int|null                      $client_id
 * @property Carbon                        $last_login_at
 * @property Carbon                        $updated_at
 * @property Carbon                        $created_at
 *
 *
 * @property Role[]|Collection             $roles
 * @property Permission[]|Collection       $permissions
 * @property Companies                     $activeCompany
 * @property Clients|null                  $client
 * @property Employees|null                $employee
 * @property Collection|CarControls[]|null $carControls
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;
    use Filterable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable
        = [
            'name',
            'email',
            'active_company_id',
            'email_verified_at',
            'username',
            'company_code',
            'password',
            'last_login_at',
            'last_login_ip',
            'profile_photo_path',
            'client_id',
        ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden
        = [
            'password',
            'remember_token',
        ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts
        = [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];

    public function activeCompany(): HasOne
    {
        return $this->hasOne(Companies::class, 'id', 'active_company_id');
    }

    public function client(): HasOne
    {
        return $this->hasOne(Clients::class, 'id', 'client_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employees::class, 'user_id', 'id');
    }

    public function carControls(): HasMany
    {
        return $this->hasMany(CarControls::class, 'user_id', 'id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }

        return $this->profile_photo_path;
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function getDefaultAddressAttribute()
    {
        return $this->addresses?->first();
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getCompanyCode(): ?string
    {
        return $this->company_code;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setCompanyCode(?string $company_code): void
    {
        $this->company_code = $company_code;
    }

    public function getLastLoginAt(): Carbon
    {
        return $this->last_login_at;
    }

    public function getActiveCompanyId(): ?int
    {
        return $this->active_company_id;
    }

    public function getProfilePhotoUrl(): ?string
    {
        return $this->profile_photo_url;
    }

    public function setActiveCompanyId(?int $active_company_id): void
    {
        $this->active_company_id = $active_company_id;
    }

    public function setProfilePhotoUrl(?string $profile_photo_url): void
    {
        $this->profile_photo_url = $profile_photo_url;
    }

    /**
     * @return int|null
     */
    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    /**
     * @param int|null $client_id
     *
     * @return User
     */
    public function setClientId(?int $client_id): User
    {
        $this->client_id = $client_id;

        return $this;
    }
}
