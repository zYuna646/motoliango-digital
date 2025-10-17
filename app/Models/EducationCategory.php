<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EducationCategory extends Model
{
    protected $fillable = ['name', 'description', 'slug'];
    
    /**
     * Get the educations for the category.
     */
    public function educations(): HasMany
    {
        return $this->hasMany(Edukasi::class, 'education_category_id');
    }
}
