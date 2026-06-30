<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collaborator extends Model
{
    protected $fillable = [
        'name', 'category_id', 'category_en', 'description_id', 'description_en', 'logo', 'order'
    ];

    public function getCategoryAttribute()
    {
        return app()->getLocale() === 'en' ? $this->category_en : $this->category_id;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_id;
    }
}
