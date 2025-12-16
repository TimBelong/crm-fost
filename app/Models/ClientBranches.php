<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property int                         $id
 * @property int                         $client_id
 * @property int                         $company_id
 * @property string|null                 $number
 * @property string|null                 $name
 * @property string|null                 $city
 * @property string|null                 $address
 * @property string|null                 $zip
 * @property string|null                 $provence
 * @property string|null                 $run
 * @property string|null                 $lc
 * @property string|null                 $gln
 * @property string|null                 $phone
 * @property string|null                 $mobile
 * @property string|null                 $contact_person
 * @property string|null                 $email
 * @property string|null                 $latitude
 * @property string|null                 $longitude
 * @property int|null                    $transportation_id
 * @property Carbon|null                 $created_at
 * @property Carbon|null                 $updated_at
 *
 *
 * @property Clients                     $client
 * @property Companies                   $company
 * @property Orders                      $orders
 * @property VisitsSchedule[]|Collection $visits
 * @property Transportation              $transportation
 */
class ClientBranches extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'client_branches';
    protected $fillable
        = [
            'client_id',
            'company_id',
            'number',
            'name',
            'city',
            'address',
            'zip',
            'provence',
            'run',
            'lc',
            'gln',
            'phone',
            'mobile',
            'contact_person',
            'email',
            'latitude',
            'longitude',
            'transportation_id',
        ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Clients::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Orders::class, 'client_branch_id', 'id');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(VisitsSchedule::class, 'client_branch_id', 'id');
    }

    public function transportation(): BelongsTo
    {
        return $this->belongsTo(Transportation::class, 'transportation_id', 'id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getClientId(): int
    {
        return $this->client_id;
    }

    public function setClientId(int $client_id): void
    {
        $this->client_id = $client_id;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function setCompanyId(int $company_id): void
    {
        $this->company_id = $company_id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): void
    {
        $this->number = $number;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getLabel(): ?string
    {
        return $this->getNumber() . ' | ' . $this->client?->getName() . ' | ' . $this->getCity() . ', '
            . $this->getAddress();
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function setZip(?string $zip): void
    {
        $this->zip = $zip;
    }

    public function getProvence(): ?string
    {
        return $this->provence;
    }

    public function setProvence(?string $provence): void
    {
        $this->provence = $provence;
    }

    public function getRun(): ?string
    {
        return $this->run;
    }

    public function setRun(?string $run): void
    {
        $this->run = $run;
    }

    public function getLc(): ?string
    {
        return $this->lc;
    }

    public function setLc(?string $lc): void
    {
        $this->lc = $lc;
    }

    public function getGln(): ?string
    {
        return $this->gln;
    }

    public function setGln(?string $gln): void
    {
        $this->gln = $gln;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): void
    {
        $this->mobile = $mobile;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }

    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    public function setContactPerson(?string $contact_person): void
    {
        $this->contact_person = $contact_person;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): ClientBranches
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): ClientBranches
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getTransportationId(): ?int
    {
        return $this->transportation_id;
    }

    public function setTransportationId(?int $transportation_id): void
    {
        $this->transportation_id = $transportation_id;
    }

    public function getTransportation(): ?Transportation
    {
        return $this->transportation;
    }
}
