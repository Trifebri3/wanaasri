<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impact extends Model
{
    protected $fillable = [
        'value', 'label_id', 'label_en', 'sublabel_id', 'sublabel_en', 'icon', 'order'
    ];

    public function getLabelAttribute()
    {
        return app()->getLocale() === 'en' ? $this->label_en : $this->label_id;
    }

    public function getSublabelAttribute()
    {
        return app()->getLocale() === 'en' ? $this->sublabel_en : $this->sublabel_id;
    }
}
