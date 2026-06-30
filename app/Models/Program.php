<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'title_id', 'title_en', 'description_id', 'description_en', 'impact_value', 'impact_label_id', 'impact_label_en', 'image', 'order'
    ];

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_id;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_id;
    }

    public function getImpactLabelAttribute()
    {
        return app()->getLocale() === 'en' ? $this->impact_label_en : $this->impact_label_id;
    }
}
