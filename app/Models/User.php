<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'address',
        'postal_code',
        'avatar',
        'is_suspended',
        'suspended_at',
        'suspension_reason',
    ];

    public function getRoleAttribute(): string
    {
        return $this->attributes['role'] ?? 'employee';
    }

    public function getAvatarAttribute(): ?string
    {
        $avatar = $this->attributes['avatar'] ?? null;
        if ($avatar) {
            // Return full URL for avatar
            return Storage::disk('public')->url('avatars/' . $avatar);
        }
        return null;
    }

    public function isAddressComplete(): bool
    {
        return !empty($this->provinsi) && !empty($this->kabupaten);
    }

    public function getProfileCompletionAttribute(): int
    {
        $fields = ['name', 'email', 'phone', 'provinsi', 'kabupaten'];
        $completed = 0;

        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $completed++;
            }
        }

        return round(($completed / count($fields)) * 100);
    }


    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['profile_completion'];


    public function scopeActive($query)
    {
        return $query->where('is_suspended', false);
    }

    public function scopeSuspended($query)
    {
        return $query->where('is_suspended', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeAddressComplete($query)
    {
        return $query->whereNotNull('provinsi')
            ->where('provinsi', '!=', '')
            ->whereNotNull('kabupaten')
            ->where('kabupaten', '!=', '');
    }

    // Admin methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCompany()
    {
        return $this->role === 'company';
    }

    public function isProgrammer()
    {
        return $this->role === 'employee';
    }

    public function suspend($reason = null)
    {
        $this->update([
            'is_suspended' => true,
            'suspended_at' => now(),
            'suspension_reason' => $reason,
        ]);
    }

    public function reactivate()
    {
        $this->update([
            'is_suspended' => false,
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);
    }
}
