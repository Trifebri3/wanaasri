<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\FileCompressionService;
use Illuminate\Http\Request;

class AdminAppearanceController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        $fonts = [
            'Plus Jakarta Sans' => 'Plus Jakarta Sans (Default Modern)',
            'Inter' => 'Inter (Clean Editorial)',
            'Poppins' => 'Poppins (Geometric Friendly)',
            'Montserrat' => 'Montserrat (Bold Headline)',
            'Outfit' => 'Outfit (Contemporary)',
            'Merriweather' => 'Merriweather (Classic Serif)',
        ];

        $pages = [
            'tentang' => ['label' => 'Halaman Tentang WAnA', 'has_bg' => true],
            'program' => ['label' => 'Halaman Program & Isu', 'has_bg' => true],
            'mitra' => ['label' => 'Halaman Mitra & Kolaborator', 'has_bg' => true],
            'tim' => ['label' => 'Halaman Tim Penggerak', 'has_bg' => true],
            'kegiatan' => ['label' => 'Halaman Kegiatan Lapangan', 'has_bg' => true],
            'galeri' => ['label' => 'Halaman Galeri Foto', 'has_bg' => false],
            'berita' => ['label' => 'Halaman Berita & Artikel', 'has_bg' => true],
            'perpustakaan' => ['label' => 'Halaman Perpustakaan', 'has_bg' => false],
            'kontak' => ['label' => 'Halaman Kontak', 'has_bg' => false],
        ];

        return view('admin.appearance.index', compact('settings', 'fonts', 'pages'));
    }

    public function update(Request $request)
    {
        $tab = $request->input('tab', 'theme');

        // 1. Handle text/color/select/textarea settings
        $inputsId = $request->input('settings', []);
        $inputsEn = $request->input('settings_en', []);

        foreach ($inputsId as $key => $val) {
            $existing = SiteSetting::where('key', $key)->first();
            $enVal = $inputsEn[$key] ?? ($existing?->value_en);

            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value_id' => $val,
                    'value_en' => $enVal,
                    'group' => $existing?->group ?? ($tab === 'headers' ? 'page_headers' : 'theme'),
                    'label' => $existing?->label ?? $key,
                    'type' => $existing?->type ?? 'text',
                ]
            );
        }

        // Handle boolean toggles when tab is sections
        if ($tab === 'sections') {
            foreach (['home_about_show', 'home_partners_show', 'home_cta_show'] as $boolKey) {
                SiteSetting::updateOrCreate(
                    ['key' => $boolKey],
                    [
                        'value_id' => $request->has("toggles.{$boolKey}") ? '1' : '0',
                        'group' => 'home_content',
                        'type' => 'boolean',
                    ]
                );
            }
        }

        // 2. Handle image uploads (wajib kompresi otomatis)
        if ($request->hasFile('images')) {
            $compressor = app(FileCompressionService::class);
            foreach ($request->file('images') as $key => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $request->validate([
                    "images.{$key}" => 'image|mimes:jpeg,png,jpg,webp,svg|max:10240',
                ]);
                $compressedUrl = $compressor->storeCompressedImage($file, 'uploads/appearance');
                $existing = SiteSetting::where('key', $key)->first();

                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value_id' => $compressedUrl,
                        'group' => $existing?->group ?? 'theme',
                        'label' => $existing?->label ?? $key,
                        'type' => 'image',
                    ]
                );
            }
        }

        SiteSetting::clearCache();

        return redirect()
            ->route('admin.appearance.index', ['tab' => $tab])
            ->with('success', 'Pengaturan tampilan web berhasil disimpan dan langsung aktif di situs publik!');
    }

    public function resetTheme()
    {
        $defaults = [
            'primary_color' => '#365e3e',
            'primary_dark_color' => '#28462e',
            'accent_color' => '#d97d25',
            'body_bg_color' => '#ffffff',
            'section_alt_bg_color' => '#fafbfa',
            'text_color' => '#4b5563',
            'heading_color' => '#365e3e',
            'font_family' => 'Plus Jakarta Sans',
            'hero_height' => '720px',
            'hero_overlay_opacity' => '80',
            'custom_css' => '',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::where('key', $key)->update(['value_id' => $value]);
        }

        SiteSetting::clearCache();

        return redirect()
            ->route('admin.appearance.index', ['tab' => 'theme'])
            ->with('success', 'Tema warna dan font berhasil dikembalikan ke pengaturan default WAnA.');
    }
}
