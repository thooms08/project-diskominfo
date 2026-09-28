<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Issue extends Model
{
    protected $table = "issues";
    protected $fillable = [
        'recomendation_id',
        'category',
        'main_topic',
        'number_of_complaints',
        'source',
    ];

    public function recomendation(): BelongsTo
    {
        return $this->belongsTo(Recomendation::class);
    }

    public function recomendation_instations(): HasMany
    {
        return $this->hasMany(RecomendationInstation::class);
    }
}
