<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;
    
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }
    
    public function hasBookmarked($edukasiId)
    {
        return $this->bookmarks()->where('edukasi_id', $edukasiId)->exists();
    }
    
    public function jawabanKuesioners()
    {
        return $this->hasMany(JawabanKuesioner::class);
    }
    
    public function kuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class)->with(['kuesioner', 'interpretasi'])->latest()->first();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_anonymous',
        'bio',
        'jenis_dm',
        'status_hubungan',
    ];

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
    
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
}
