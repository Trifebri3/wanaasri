<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = [
        'title_id',
        'title_en',
        'category',
        'cover_image',
        'file_url',
        'description_id',
        'description_en',
        'file_size',
        'file_type',
        'year',
        'download_count',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'download_count' => 'integer',
    ];

    public function downloads(): HasMany
    {
        return $this->hasMany(DocumentDownload::class)->orderBy('downloaded_at', 'desc');
    }

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'en' && !empty($this->title_en)
            ? $this->title_en
            : $this->title_id;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en' && !empty($this->description_en)
            ? $this->description_en
            : $this->description_id;
    }

    public function getCoverAttribute()
    {
        if (empty($this->cover_image)) {
            return asset('images/logo1.png');
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        if (str_starts_with($this->cover_image, '/storage') || str_starts_with($this->cover_image, 'storage/')) {
            return asset($this->cover_image);
        }

        return asset('storage/' . $this->cover_image);
    }
}
