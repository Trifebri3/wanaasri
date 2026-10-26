<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title_id',
        'title_en',
        'subtitle_id',
        'subtitle_en',
        'image',
        'button_text_id',
        'button_text_en',
        'button_url',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' && !empty($this->title_en)
            ? $this->title_en
            : $this->title_id;
    }

    public function getSubtitleAttribute()
    {
        return app()->getLocale() === 'en' && !empty($this->subtitle_en)
            ? $this->subtitle_en
            : $this->subtitle_id;
    }

    public function getButtonTextAttribute()
    {
        return app()->getLocale() === 'en' && !empty($this->button_text_en)
            ? $this->button_text_en
            : ($this->button_text_id ?: 'Bergabung Sekarang');
    }
}
