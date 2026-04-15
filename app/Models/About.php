<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class About extends Model
{
    use HasFactory;

    protected $table = 'abouts';

    protected $fillable = [
        'user_id',
        'bio', // ✅ GANTI dari description ke bio
        'professional_vision',
        'mission',
        'location',
        'date_of_birth',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 AUTO isi user_id
    protected static function booted()
    {
        static::creating(function ($about) {
            $about->user_id = auth()->id();
        });
    }
}
