<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title_id', 'title_en', 'date', 'location_id', 'location_en', 'description_id', 'description_en', 'image'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_id;
    }

    public function getLocationAttribute()
    {
        return app()->getLocale() === 'en' ? $this->location_en : $this->location_id;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_id;
    }
}
