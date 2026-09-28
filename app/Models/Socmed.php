<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Socmed extends Model
{
    protected $table = "socmeds";
    protected $fillable = [
        'uuid',
        'socmed_account',
        'image',
        'news',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function socmed_instations(): HasMany
    {
        return $this->hasMany(SocmedInstation::class);
    }
}
