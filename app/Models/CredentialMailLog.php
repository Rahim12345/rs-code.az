<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Giriş məlumatı göndərmə jurnalı — parolsuz (kimə, layihə, vaxt, göndərən admin).
 */
class CredentialMailLog extends Model
{
    protected $fillable = [
        'admin_id',
        'admin_email',
        'recipient_email',
        'recipient_name',
        'project_name',
        'status',
    ];
}
