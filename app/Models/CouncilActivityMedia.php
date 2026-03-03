<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouncilActivityMedia extends Model
{
    protected $guarded = ['id'];

    protected $table = 'council_activity_media';

    // Relationships
    public function activity(): BelongsTo
    {
        return $this->belongsTo(CouncilActivity::class, 'council_activity_id');
    }

    // Accessors
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getIsVideoAttribute(): bool
    {
        return $this->media_type === 'video';
    }
}
