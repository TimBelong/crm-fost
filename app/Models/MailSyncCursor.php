<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailSyncCursor extends Model
{
    use HasFactory;

    protected $fillable = [
        'upn', 'mail_folder_id', 'cursor',
    ];
}
