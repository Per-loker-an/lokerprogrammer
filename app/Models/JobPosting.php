<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CompanyProfile;
use App\Models\Category;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'salary_range',
        'location',
        'job_type',
        'category_id',
        'contact_email',
        'contact_whatsapp',
        'application_link',
        'company_profile_id',
        'status',
        'is_flagged',
        'admin_notes',
        'flagged_at',
        'flagged_by',
    ];

    protected $casts = [
        'is_flagged' => 'boolean',
        'flagged_at' => 'datetime',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function flaggedBy()
    {
        return $this->belongsTo(User::class, 'flagged_by');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeFlagged($query)
    {
        return $query->where('is_flagged', true);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_profile_id', $companyId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Admin methods
    public function flag($reason = null, $adminId = null)
    {
        $this->update([
            'is_flagged' => true,
            'flagged_at' => now(),
            'flagged_by' => $adminId,
            'admin_notes' => $reason,
        ]);
    }

    public function unflag()
    {
        $this->update([
            'is_flagged' => false,
            'flagged_at' => null,
            'flagged_by' => null,
            'admin_notes' => null,
        ]);
    }

    public function forceClose($reason = null)
    {
        $this->update([
            'status' => 'closed',
            'is_flagged' => true,
            'admin_notes' => $reason,
        ]);
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return $this->status === 'open' && !$this->is_flagged;
    }

    public function getFormattedSalaryAttribute()
    {
        return $this->salary_range ?: 'Negotiable';
    }

    public function getCategoryLogoAttribute()
    {
        return $this->category ? $this->category->logo_url : null;
    }
}
