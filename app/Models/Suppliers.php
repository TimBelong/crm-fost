<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileTypes;
use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 *
 * @property int                             $id
 * @property int                             $company_id
 * @property string                          $type
 * @property string                          $company_name
 * @property string|null                     $ico
 * @property string                          $contact_person
 * @property Carbon|null                     $contract_until_date
 * @property string                          $phone
 * @property string                          $email
 * @property Carbon|null                     $created_at
 * @property Carbon|null                     $updated_at
 * @property Files                           $contractFile
 * @property Files                           $priceListFile
 * @property Files[]|Collection              $attachments
 *
 * @property Companies                       $company
 * @property Services[]|Collection           $services
 * @property Employees[]|Collection          $employees
 * @property SupplierActivities[]|Collection $activities
 */
class Suppliers extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $fillable
        = [
            'id',
            'company_id',
            'company_name',
            'ico',
            'contact_person',
            'contract_until_date',
            'phone',
            'email',
            'type',
            'name',
            'created_at',
            'updated_at',
        ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employees::class,
            'employee_has_supplier',
            'supplier_id',
            'employee_id'
        );
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Services::class,
            'supplier_services',
            'supplier_id',
            'service_id'
        );
    }

    public function contractfile(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::SUPPLIER_CONTRACT])
            ->orderBy('created_at', 'desc');
    }

    public function pricelistfile(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::SUPPLIER_PRICE_LIST])
            ->orderBy('created_at', 'desc');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::SUPPLIER_ATTACHMENT]);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         SupplierActivities::class,
            table:           'supplier_has_activity',
            foreignPivotKey: 'supplier_id',
            relatedPivotKey: 'activity_id'
        )->select(['supplier_activities.id', 'supplier_activities.name']);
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

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getCompanyName(): string
    {
        return $this->company_name;
    }

    public function setCompanyName(string $company_name): void
    {
        $this->company_name = $company_name;
    }

    public function getContactPerson(): string
    {
        return $this->contact_person;
    }

    public function setContactPerson(string $contact_person): void
    {
        $this->contact_person = $contact_person;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getIco(): ?string
    {
        return $this->ico;
    }

    public function setIco(?string $ico): void
    {
        $this->ico = $ico;
    }

    public function getContractUntilDate(): ?Carbon
    {
        return $this->contract_until_date;
    }

    public function setContractUntilDate(?Carbon $contract_until_date): void
    {
        $this->contract_until_date = $contract_until_date;
    }
}
