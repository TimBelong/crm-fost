<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int         $id
 * @property int         $user_id
 * @property int         $profile_type
 * @property string|null $company_name
 * @property string|null $contact_person
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $web
 * @property string|null $first_name
 * @property string|null $last_name
 * @property int|null    $created_at
 * @property int|null    $updated_at
 *
 * @property User        $user
 */
class UserProfile extends Model
{
    use HasFactory;
    use HasTimestamps;

    protected $table = 'user_profile';
    protected $fillable
        = [
            'user_id',
            'profile_type',
            'company_name',
            'contact_person',
            'phone',
            'email',
            'web',
            'first_name',
            'last_name',
        ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getProfileType(): int
    {
        return $this->profile_type;
    }

    public function getCompanyName(): ?string
    {
        return $this->company_name;
    }

    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getWeb(): ?string
    {
        return $this->web;
    }

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function getCreatedAt(): ?int
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?int
    {
        return $this->updated_at;
    }
}
