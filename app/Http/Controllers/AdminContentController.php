<?php

namespace App\Http\Controllers;

use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Services\FileCompressionService;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function index(Request $request)
    {
        $selectedPage = $request->query('page', 'all');
        $query = PageSection::orderBy('page')->orderBy('order')->orderBy('id');

        if ($selectedPage !== 'all') {
            $query->where('page', $selectedPage);
        }

        $sections = $query->get();
        $pages = PageSection::availablePages();
        $layouts = PageSection::availableLayouts();
        $settings = SiteSetting::all()->keyBy('key');

        return view('admin.content.index', compact('sections', 'pages', 'layouts', 'selectedPage', 'settings'));
    }

    public function storeSection(Request $request)
    {
        $validated = $request->validate([
            'page' => 'required|string|max:50',
            'layout_type' => 'required|string|max:50',
            'badge_id' => 'nullable|string|max:120',
            'badge_en' => 'nullable|string|max:120',
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_id' => 'nullable|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string|max:500',
            'bg_color' => 'nullable|string|max:20',
            'text_color' => 'nullable|string|max:20',
            'button_text_id' => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = app(FileCompressionService::class)->storeCompressedImage($request->file('image'), 'uploads/sections');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->image_url);
        }

        PageSection::create([
            'page' => $validated['page'],
            'layout_type' => $validated['layout_type'],
            'badge_id' => $validated['badge_id'] ?? null,
            'badge_en' => $validated['badge_en'] ?? null,
            'title_id' => $validated['title_id'],
            'title_en' => $validated['title_en'] ?? null,
            'content_id' => $validated['content_id'] ?? null,
            'content_en' => $validated['content_en'] ?? null,
            'image' => $imagePath,
            'bg_color' => !empty($validated['bg_color']) ? $validated['bg_color'] : '#ffffff',
            'text_color' => !empty($validated['text_color']) ? $validated['text_color'] : '#1f2937',
            'button_text_id' => $validated['button_text_id'] ?? null,
            'button_text_en' => $validated['button_text_en'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()
            ->route('admin.content.index', ['tab' => 'sections', 'page' => $validated['page']])
            ->with('success', 'Blok konten web baru berhasil ditambahkan dan langsung tampil di halaman tersebut!');
    }

    public function updateSection(Request $request, $id)
    {
        $section = PageSection::findOrFail($id);

        $validated = $request->validate([
            'page' => 'required|string|max:50',
            'layout_type' => 'required|string|max:50',
            'badge_id' => 'nullable|string|max:120',
            'badge_en' => 'nullable|string|max:120',
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_id' => 'nullable|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string|max:500',
            'bg_color' => 'nullable|string|max:20',
            'text_color' => 'nullable|string|max:20',
            'button_text_id' => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $imagePath = $section->image;
        if ($request->hasFile('image')) {
            $imagePath = app(FileCompressionService::class)->storeCompressedImage($request->file('image'), 'uploads/sections');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->image_url);
        }

        $section->update([
            'page' => $validated['page'],
            'layout_type' => $validated['layout_type'],
            'badge_id' => $validated['badge_id'] ?? null,
            'badge_en' => $validated['badge_en'] ?? null,
            'title_id' => $validated['title_id'],
            'title_en' => $validated['title_en'] ?? null,
            'content_id' => $validated['content_id'] ?? null,
            'content_en' => $validated['content_en'] ?? null,
            'image' => $imagePath,
            'bg_color' => !empty($validated['bg_color']) ? $validated['bg_color'] : '#ffffff',
            'text_color' => !empty($validated['text_color']) ? $validated['text_color'] : '#1f2937',
            'button_text_id' => $validated['button_text_id'] ?? null,
            'button_text_en' => $validated['button_text_en'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('admin.content.index', ['tab' => 'sections', 'page' => $validated['page']])
            ->with('success', 'Blok konten web berhasil diperbarui.');
    }

    public function toggleSection($id)
    {
        $section = PageSection::findOrFail($id);
        $section->is_active = !$section->is_active;
        $section->save();

        return back()->with('success', 'Status tampilan blok konten berhasil diubah.');
    }

    public function deleteSection($id)
    {
        $section = PageSection::findOrFail($id);
        $section->delete();

        return back()->with('success', 'Blok konten web berhasil dihapus.');
    }

    public function updateStaticContent(Request $request)
    {
        $tab = $request->input('tab', 'home_content');
        $inputsId = $request->input('settings', []);
        $inputsEn = $request->input('settings_en', []);

        foreach ($inputsId as $key => $val) {
            $existing = SiteSetting::where('key', $key)->first();
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value_id' => $val,
                    'value_en' => $inputsEn[$key] ?? ($existing?->value_en),
                    'group' => $existing?->group ?? $tab,
                    'label' => $existing?->label ?? $key,
                    'type' => $existing?->type ?? 'text',
                ]
            );
        }

        if ($request->hasFile('images')) {
            $compressor = app(FileCompressionService::class);
            foreach ($request->file('images') as $key => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $request->validate([
                    "images.{$key}" => 'image|mimes:jpeg,png,jpg,webp,svg|max:10240',
                ]);
                $compressedUrl = $compressor->storeCompressedImage($file, 'uploads/content');
                $existing = SiteSetting::where('key', $key)->first();
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value_id' => $compressedUrl,
                        'group' => $existing?->group ?? $tab,
                        'label' => $existing?->label ?? $key,
                        'type' => 'image',
                    ]
                );
            }
        }

        SiteSetting::clearCache();

        return redirect()
            ->route('admin.content.index', ['tab' => $tab])
            ->with('success', 'Isi konten web berhasil diperbarui!');
    }
}
