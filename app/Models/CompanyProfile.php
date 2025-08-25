<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jobs()
    {
        return $this->hasMany(JobPosting::class);
    }

    // Accessors for admin dashboard
    public function getActiveJobsCountAttribute()
    {
        return $this->jobs()->where('status', 'open')->count();
    }

    public function getFlaggedJobsCountAttribute()
    {
        return $this->jobs()->where('is_flagged', true)->count();
    }

    public function getTotalJobsCountAttribute()
    {
        return $this->jobs()->count();
    }
}
