<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiAgent extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'companies' => 'array',
        'skills'    => 'array',
        'active'    => 'boolean',
    ];

    public const DEPARTMENTS = [
        'rehberlik' => 'Rəhbərlik',
        'destek'    => 'Müştəri dəstəyi',
        'mehsul'    => 'Məhsullar',
        'marketinq' => 'Marketinq və SEO',
        'texniki'   => 'Texniki şöbə',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(AiTask::class, 'agent_id');
    }

    public function departmentLabel(): string
    {
        return self::DEPARTMENTS[$this->department] ?? $this->department;
    }
}
