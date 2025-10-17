<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuesioner extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function pertanyaans(): HasMany
    {
        return $this->hasMany(Pertanyaan::class)->orderBy('urutan');
    }

    public function interpretasiHasils(): HasMany
    {
        return $this->hasMany(InterpretasiHasil::class)->orderBy('skor_min');
    }

    public function getInterpretasi(int $totalSkor)
    {
        return $this->interpretasiHasils()
            ->where('skor_min', '<=', $totalSkor)
            ->where('skor_max', '>=', $totalSkor)
            ->first();
    }
}
