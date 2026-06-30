<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title_id', 'title_en', 'category_id', 'category_en', 'image', 'description_id', 'description_en'
    ];

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_id;
    }

    public function getCategoryAttribute()
    {
        return app()->getLocale() === 'en' ? $this->category_en : $this->category_id;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_id;
    }
}
