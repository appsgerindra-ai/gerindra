<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CouncilActivity extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public const CATEGORIES = [
        'rapat' => 'Rapat',
        'kunjungan' => 'Kunjungan Kerja',
        'sosialisasi' => 'Sosialisasi',
        'pelatihan' => 'Pelatihan',
        'bakti_sosial' => 'Bakti Sosial',
        'musyawarah' => 'Musyawarah',
        'umum' => 'Kegiatan Umum',
    ];

    // Relationships
    public function member(): BelongsTo
    {
        return $this->belongsTo(CouncilMember::class, 'council_member_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(CouncilActivityMedia::class)->orderBy('sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessors
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->activity_date->translatedFormat('d F Y');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderByDesc('activity_date')->limit($limit);
    }
}
