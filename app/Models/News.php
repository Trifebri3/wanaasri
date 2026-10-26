<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title_id', 'title_en', 'slug', 'content_id', 'content_en', 'image', 'views', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_id;
    }

    public function getContentAttribute()
    {
        return app()->getLocale() === 'en' ? $this->content_en : $this->content_id;
    }
}
