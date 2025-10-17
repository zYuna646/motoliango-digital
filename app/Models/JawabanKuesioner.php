<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanKuesioner extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kuesioner_id',
        'total_skor',
        'detail_jawaban',
        'interpretasi_id'
    ];

    protected $casts = [
        'detail_jawaban' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class);
    }

    public function interpretasi(): BelongsTo
    {
        return $this->belongsTo(InterpretasiHasil::class, 'interpretasi_id');
    }
}