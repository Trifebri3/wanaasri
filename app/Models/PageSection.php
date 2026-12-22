<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page',
        'layout_type',
        'badge_id',
        'badge_en',
        'title_id',
        'title_en',
        'content_id',
        'content_en',
        'image',
        'bg_color',
        'text_color',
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

    public function getBadgeAttribute(): ?string
    {
        return app()->getLocale() === 'en' && $this->badge_en ? $this->badge_en : $this->badge_id;
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->title_en ? $this->title_en : $this->title_id;
    }

    public function getContentAttribute(): ?string
    {
        return app()->getLocale() === 'en' && $this->content_en ? $this->content_en : $this->content_id;
    }

    public function getButtonTextAttribute(): ?string
    {
        return app()->getLocale() === 'en' && $this->button_text_en ? $this->button_text_en : $this->button_text_id;
    }

    public static function availablePages(): array
    {
        return [
            'home' => 'Beranda (Home)',
            'tentang' => 'Tentang WAnA',
            'program' => 'Program & Fokus Isu',
            'mitra' => 'Mitra & Kolaborator',
            'tim' => 'Tim Penggerak',
            'kegiatan' => 'Kegiatan Lapangan',
            'galeri' => 'Galeri Foto',
            'berita' => 'Berita & Artikel',
            'perpustakaan' => 'Perpustakaan & Dokumen',
            'kontak' => 'Hubungi Kami (Kontak)',
        ];
    }

    public static function availableLayouts(): array
    {
        return [
            'text_image_right' => 'Teks Kiri + Foto Kanan',
            'text_image_left' => 'Foto Kiri + Teks Kanan',
            'banner_cta' => 'Banner Full-Width + Tombol Aksi',
            'rich_text' => 'Artikel / Narasi Tengah',
            'quote' => 'Kutipan / Highlight Besar',
            'image_showcase' => 'Showcase Foto Lebar + Keterangan',
        ];
    }
}
