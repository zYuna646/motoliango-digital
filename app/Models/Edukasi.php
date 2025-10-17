<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Edukasi extends Model
{
    protected $fillable = [
        'name',
        'content',
        'cover',
        'images',
        'education_category_id',
        'excerpt'
    ];

    protected $casts = [
        'images' => 'array'
    ];
    
    /**
     * Get the category that owns the education.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EducationCategory::class, 'education_category_id');
    }
    
    /**
     * Get the excerpt of the content.
     */
    public function getShortContentAttribute()
    {
        return $this->excerpt ?? substr(strip_tags($this->content), 0, 150) . '...';
    }
}
