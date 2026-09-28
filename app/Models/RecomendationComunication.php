<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecomendationComunication extends Model
{
    protected $table = 'recomendation_comunications';
    protected $fillable = [
        'recomendation_id',
        'content',
    ];

    public function recomendation(): BelongsTo
    {
        return $this->belongsTo(Recomendation::class);
    }
}
