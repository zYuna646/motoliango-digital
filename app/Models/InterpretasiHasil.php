<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterpretasiHasil extends Model
{
    use HasFactory;

    protected $fillable = ['kuesioner_id', 'skor_min', 'skor_max', 'label', 'deskripsi'];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class);
    }
}
