<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'phone',
        'address',
        'bio',
        'profile_image',
        'cv_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image && \Storage::disk('public')->exists($this->profile_image)) {
            return asset('storage/' . $this->profile_image);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4e73df&color=fff&size=150&rounded=true';
    }
    
    public function getCvUrlAttribute()
    {
        if ($this->cv_path && \Storage::disk('public')->exists($this->cv_path)) {
            return asset('storage/' . $this->cv_path);
        }
        return null;
    }
}