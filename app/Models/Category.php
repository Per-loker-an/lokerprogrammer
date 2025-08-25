<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo_path',
    ];

    protected $appends = ['logo_url'];

    // Relationship with job postings
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }

    // Accessor for logo URL
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->logo_path);
    }

    // Check if category can be deleted
    public function canBeDeleted(): bool
    {
        return $this->jobPostings()->count() === 0;
    }

    // Scope for categories with jobs
    public function scopeWithJobs($query)
    {
        return $query->has('jobPostings');
    }

    // Scope for categories without jobs
    public function scopeWithoutJobs($query)
    {
        return $query->doesntHave('jobPostings');
    }

    // Get popular categories
    public static function getPopular($limit = 10)
    {
        return self::withCount('jobPostings')
            ->orderBy('job_postings_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
