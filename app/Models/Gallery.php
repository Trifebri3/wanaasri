<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'slug',
        'title_id',
        'title_en',
        'category_id',
        'category_en',
        'location_id',
        'location_en',
        'event_date',
        'image',
        'photos',
        'is_featured',
        'description_id',
        'description_en'
    ];

    protected $casts = [
        'photos' => 'array',
        'event_date' => 'date',
        'is_featured' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($album) {
            if (empty($album->slug)) {
                $base = Str::slug($album->title_id ?: $album->title_en ?: 'album');
                $slug = $base;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . (++$count);
                }
                $album->slug = $slug;
            }
        });
    }

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' ? ($this->title_en ?: $this->title_id) : ($this->title_id ?: $this->title_en);
    }

    public function getCategoryAttribute()
    {
        return app()->getLocale() === 'en' ? ($this->category_en ?: $this->category_id) : ($this->category_id ?: $this->category_en);
    }

    public function getLocationAttribute()
    {
        return app()->getLocale() === 'en' ? ($this->location_en ?: $this->location_id) : ($this->location_id ?: $this->location_en);
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' ? ($this->description_en ?: $this->description_id) : ($this->description_id ?: $this->description_en);
    }

    public function getPhotosListAttribute()
    {
        $photos = $this->photos;
        if (is_array($photos) && count($photos) > 0) {
            return $photos;
        }

        if (!empty($this->image)) {
            return [$this->image];
        }

        return ['/images/gambar1.png'];
    }

    public function getPhotoCountAttribute()
    {
        return count($this->photos_list);
    }
}
