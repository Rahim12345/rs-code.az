<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tapşırığın sübutu: mənbə mesajı, göndərən, fayl (sha256) */
class AiTaskEvidence extends Model
{
    protected $table = 'ai_task_evidence';

    protected $guarded = ['id'];

    protected $casts = [
        'is_group'    => 'boolean',
        'mesaj_vaxti' => 'datetime',
        'meta'        => 'array',
        'olcu'        => 'integer',
    ];

    public const KANALLAR = [
        'whatsapp'  => 'WhatsApp',
        'instagram' => 'Instagram',
        'email'     => 'E-poçt',
        'panel'     => 'Panel',
        'terminal'  => 'Terminal',
        'sayt'      => 'Sayt',
        'telefon'   => 'Telefon',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(AiTask::class, 'task_id');
    }

    public function kanalLabel(): string
    {
        return trim((self::KANALLAR[$this->kanal] ?? $this->kanal) . ' ' . ($this->hesab ?? ''));
    }
}
