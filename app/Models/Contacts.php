<?php

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int            $id
 * @property int|null       $client_branch_id
 * @property string|null    $type
 * @property string|null    $name
 * @property string|null    $email
 * @property string|null    $position
 * @property string|null    $services
 * @property string|null    $phone
 * @property Carbon|null    $created_at
 * @property Carbon|null    $updated_at
 *
 * @property ClientBranches $branch
 */
class Contacts extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'contacts';

    protected $fillable
        = [
            'client_branch_id',
            'type',
            'name',
            'email',
            'position',
            'services',
            'phone',
        ];

    public function branch()
    {
        return $this->belongsTo(ClientBranches::class, 'client_branch_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Contacts
    {
        $this->id = $id;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): Contacts
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): Contacts
    {
        $this->type = $type;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): Contacts
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): Contacts
    {
        $this->email = $email;

        return $this;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(?string $position): Contacts
    {
        $this->position = $position;

        return $this;
    }

    public function getServices(): ?string
    {
        return $this->services;
    }

    public function setServices(?string $services): Contacts
    {
        $this->services = $services;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): Contacts
    {
        $this->phone = $phone;

        return $this;
    }
}
