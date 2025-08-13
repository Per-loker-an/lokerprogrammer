<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    /** @use HasFactory<\Database\Factories\JobPostingFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'company_profile_id',
        'salary_range',
        'requirements',
        'contact_whatsapp',
        'contact_email',
        'status',
        'job_type',
        'description',
        'location',
        'application_link',
        'category',
    ];

    public function company()
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }
}
