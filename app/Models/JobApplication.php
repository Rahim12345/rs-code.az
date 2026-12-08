<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Vakansiya / müraciət (Rahimin şəxsi iş axtarışı).
 */
class JobApplication extends Model
{
    public const STATUSES = [
        'tapildi'     => 'Tapıldı',
        'qaralama'    => 'Qaralama',
        'gonderildi'  => 'Göndərildi',
        'cavab_geldi' => 'Cavab gəldi',
        'musahibe'    => 'Müsahibə',
        'teklif'      => 'Təklif',
        'imtina'      => 'İmtina',
        'kecdi'       => 'Vaxtı keçib',
        'atlandi'     => 'Atlandı',
    ];

    public const APPLY_METHODS = ['email', 'form', 'site'];

    /** Müraciət edilmiş sayılan statuslar */
    public const APPLIED = ['gonderildi', 'cavab_geldi', 'musahibe', 'teklif', 'imtina'];

    /** Geri dönüş olmuş statuslar */
    public const RESPONDED = ['cavab_geldi', 'musahibe', 'teklif', 'imtina'];

    /** Hələ müraciət edilməmiş (son tarix keçə bilər) */
    public const PENDING = ['tapildi', 'qaralama'];

    protected $fillable = [
        'source', 'external_id', 'url', 'title', 'company', 'salary', 'location',
        'published_at', 'deadline_at', 'contact_email', 'apply_method', 'status',
        'applied_at', 'response_at', 'letter', 'cv_file', 'notes',
    ];

    protected $casts = [
        'published_at' => 'date:Y-m-d',
        'deadline_at'  => 'date:Y-m-d',
        'applied_at'   => 'datetime',
        'response_at'  => 'datetime',
    ];

    /** URL normallaşdırma — eyni vakansiya fərqli yazılışla iki dəfə düşməsin */
    public static function normalizeUrl(string $url): string
    {
        $url = trim($url);
        $url = preg_replace('/#.*$/', '', $url);

        return rtrim($url, '/');
    }

    /** Köhnə yazılış (cavab_gəldi) üçün uyğunluq */
    public static function normalizeStatus(?string $status): ?string
    {
        return $status === 'cavab_gəldi' ? 'cavab_geldi' : $status;
    }

    /** Vaxtı keçənlər: status=kecdi və ya müraciət olunmamış + son tarix keçib */
    public function scopeExpired(Builder $q): Builder
    {
        return $q->where(fn ($w) => $w->where('status', 'kecdi')
            ->orWhere(fn ($x) => $x->whereIn('status', self::PENDING)
                ->whereNotNull('deadline_at')->whereDate('deadline_at', '<', today())));
    }

    public function scopeNotExpired(Builder $q): Builder
    {
        return $q->where('status', '!=', 'kecdi')
            ->where(fn ($w) => $w->whereNotIn('status', self::PENDING)
                ->orWhereNull('deadline_at')
                ->orWhereDate('deadline_at', '>=', today()));
    }

    public function isExpired(): bool
    {
        return $this->status === 'kecdi'
            || (in_array($this->status, self::PENDING, true) && $this->deadline_at && $this->deadline_at->lt(today()));
    }

    /**
     * Status dəyişəndə tarixləri avtomatik qoy (boşdursa).
     */
    public static function stampStatus(array &$data, ?self $job = null): void
    {
        $status = $data['status'] ?? null;
        if (! $status) {
            return;
        }
        if (in_array($status, self::APPLIED, true) && empty($data['applied_at']) && ! $job?->applied_at) {
            $data['applied_at'] = now();
        }
        if (in_array($status, self::RESPONDED, true) && empty($data['response_at']) && ! $job?->response_at) {
            $data['response_at'] = now();
        }
    }
}
