<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OTP extends Model
{
    protected $fillable = [
        'user_id',
        'otp_code',
        'expires_at',
        'otp_type',
        'is_used'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
