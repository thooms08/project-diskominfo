<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Recomendation extends Model
{
    protected $table = "recomendations";
    protected $fillable = [
        'uuid',
        'reference_number',
        'domination',
        'conclusion',
    ];

    /**
     * Beritahu Laravel untuk resolve route model binding via kolom uuid,
     * bukan id. Sehingga {recomendation} di route akan dicari berdasarkan uuid.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Auto-generate uuid saat record baru dibuat.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function dears(): HasMany
    {
        return $this->hasMany(Dear::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    public function comunications(): HasMany
    {
        return $this->hasMany(RecomendationComunication::class);
    }
}
