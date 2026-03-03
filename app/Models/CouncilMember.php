<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CouncilMember extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'education' => 'array',
        'experience' => 'array',
        'contact_info' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->slug)) {
                $member->slug = Str::slug($member->name);
                // Ensure unique slug
                $count = static::where('slug', 'like', $member->slug . '%')->count();
                if ($count > 0) {
                    $member->slug .= '-' . ($count + 1);
                }
            }
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(CouncilActivity::class)->orderByDesc('activity_date');
    }

    public function publishedActivities(): HasMany
    {
        return $this->hasMany(CouncilActivity::class)
            ->where('status', 'published')
            ->orderByDesc('activity_date');
    }

    // Accessors
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && file_exists(storage_path('app/public/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        // Default avatar with initials
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&size=200&background=DC2626&color=fff&bold=true';
    }

    public function getTotalActivitiesAttribute(): int
    {
        return $this->activities()->count();
    }

    public function getMonthlyActivitiesAttribute(): int
    {
        return $this->activities()
            ->whereMonth('activity_date', now()->month)
            ->whereYear('activity_date', now()->year)
            ->count();
    }

    public function getTotalMediaAttribute(): int
    {
        return CouncilActivityMedia::whereIn(
            'council_activity_id',
            $this->activities()->pluck('id')
        )->count();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
