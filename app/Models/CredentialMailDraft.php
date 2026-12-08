<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Giriş məlumatı qaralaması — parolsuz.
 */
class CredentialMailDraft extends Model
{
    protected $fillable = [
        'recipient_email',
        'recipient_name',
        'project_name',
        'login_url',
        'username',
        'note',
        'created_by',
    ];
}
