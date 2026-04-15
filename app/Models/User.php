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
        'username',
        'email',
        'password',
        'photo_profile',
        'short_bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ✅ biarkan ini, jangan hash manual lagi di Filament
    protected $casts = [
        'password' => 'hashed',
    ];

    protected $appends = ['photo_profile_url'];

    /**
     * ✅ Accessor foto profile (lebih aman)
     */
    public function getPhotoProfileUrlAttribute(): ?string
    {
        if ($this->photo_profile && file_exists(public_path('storage/' . $this->photo_profile))) {
            return asset('storage/' . $this->photo_profile);
        }

        // fallback avatar otomatis
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }

    /**
     * Relations
     */
    public function about()
    {
        return $this->hasOne(About::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
