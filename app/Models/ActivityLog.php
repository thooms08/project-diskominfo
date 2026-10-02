<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'document_type',
        'document_label',
    ];

    /** Label aksi dalam Bahasa Indonesia. */
    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'create' => 'Membuat',
            'edit'   => 'Mengedit',
            'delete' => 'Menghapus',
            default  => ucfirst($this->action),
        };
    }

    /** Label tipe dokumen dalam Bahasa Indonesia. */
    public function getDocumentTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'rekomendasi' => 'Surat Rekomendasi',
            'medsos'      => 'Lampiran Media Sosial',
            'koran'       => 'Lampiran Koran',
            default       => ucfirst($this->document_type),
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
