<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarKonsultasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'konsultasi_id',
        'user_id',
        'komentar',
        'is_admin_reply'
    ];

    protected $casts = [
        'is_admin_reply' => 'boolean',
    ];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}