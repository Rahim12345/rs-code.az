<?php

namespace App\Models;

use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiTask extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'received_at'  => 'datetime',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUSES = [
        'yeni'     => 'Yeni',
        'icrada'   => 'İcrada',
        'gozleyir' => 'Gözləyir',
        'bitdi'    => 'Bitdi',
        'legv'     => 'Ləğv',
    ];

    public const PRIORITIES = [
        'asagi'  => 'Aşağı',
        'normal' => 'Normal',
        'yuksek' => 'Yüksək',
        'tecili' => 'Təcili',
    ];

    public const CHANNELS = [
        'whatsapp' => 'WhatsApp',
        'instagram' => 'Instagram',
        'email'    => 'E-poçt',
        'sayt'     => 'Sayt',
        'telefon'  => 'Telefon',
        'terminal' => 'Terminal',
    ];

    public function evidence(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AiTaskEvidence::class, 'task_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'agent_id');
    }

    /** Gəlişdən bitənə qədər (dəqiqə) */
    public function totalMinutes(): ?int
    {
        if (!$this->received_at || !$this->completed_at) {
            return null;
        }
        return (int) max(0, $this->received_at->diffInMinutes($this->completed_at));
    }

    /** İşin özü (başlanğıcdan bitənə qədər, dəqiqə) */
    public function workMinutes(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }
        return (int) max(0, $this->started_at->diffInMinutes($this->completed_at));
    }

    public static function humanMinutes(?int $m): string
    {
        if ($m === null) {
            return '—';
        }
        if ($m < 1) {
            return '1 dəq-dən az';
        }
        $h = intdiv($m, 60);
        $d = intdiv($h, 24);
        if ($d > 0) {
            return $d . ' gün ' . ($h % 24) . ' saat';
        }
        if ($h > 0) {
            return $h . ' saat ' . ($m % 60) . ' dəq';
        }
        return $m . ' dəq';
    }
}
