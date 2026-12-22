<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\News;
use App\Models\Team;
use App\Models\Program;
use App\Models\Impact;
use App\Models\Collaborator;
use App\Models\Activity;
use App\Models\Gallery;
use App\Models\Slider;
use App\Models\Document;
use App\Models\DocumentDownload;
use App\Services\FileCompressionService;

class AdminController extends Controller
{
    // Authentication
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // Dashboard
    public function dashboard()
    {
        $counts = [
            'sliders' => Slider::count(),
            'news' => News::count(),
            'teams' => Team::count(),
            'programs' => Program::count(),
            'impacts' => Impact::count(),
            'collaborators' => Collaborator::count(),
            'activities' => Activity::count(),
            'galleries' => Gallery::count(),
            'documents' => Document::count(),
            'downloads' => DocumentDownload::count(),
            'sections' => \App\Models\PageSection::count(),
            'visits' => \App\Models\PageVisit::count(),
            'visits_today' => \App\Models\PageVisit::whereDate('visited_at', today())->count(),
            'messages_unread' => \App\Models\ContactMessage::where('is_read', false)->count(),
        ];
        return view('admin.dashboard', compact('counts'));
    }

    // Helpers (Semua gambar yang diunggah otomatis dikompres & dioptimasi ke WebP/JPEG)
    private function handleImageUpload(Request $request, $fieldName, $currentPath = null, string $directory = 'uploads')
    {
        if ($request->hasFile($fieldName)) {
            $request->validate([
                $fieldName => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240' // max 10MB sebelum kompresi
            ], [
                "$fieldName.max" => "Ukuran gambar tidak boleh melebihi 10MB.",
                "$fieldName.image" => "Berkas harus berupa gambar valid (JPG, PNG, WEBP, SVG)."
            ]);

            $file = $request->file($fieldName);
            return app(FileCompressionService::class)->storeCompressedImage($file, $directory);
        }
        return $currentPath;
    }

    // 1. News CRUD (Full Media Editorial Studio)
    public function newsIndex()
    {
        $news = News::orderBy('published_at', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function newsCreate()
    {
        return view('admin.news.form', ['article' => null]);
    }

    public function newsEdit($id)
    {
        $article = News::findOrFail($id);
        return view('admin.news.form', compact('article'));
    }

    public function newsUploadInlineImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:10240',
        ]);

        $url = app(FileCompressionService::class)->storeCompressedImage($request->file('image'), 'uploads/articles');

        return response()->json(['url' => $url]);
    }

    public function newsStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_id' => 'required|string',
            'content_en' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:10240',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', null, 'uploads/news');
        $titleEn = $request->filled('title_en') ? $request->title_en : $request->title_id;
        $contentEn = $request->filled('content_en') ? $request->content_en : $request->content_id;

        $baseSlug = Str::slug($request->title_id);
        $slug = $baseSlug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        News::create([
            'title_id' => $request->title_id,
            'title_en' => $titleEn,
            'slug' => $slug,
            'content_id' => $request->content_id,
            'content_en' => $contentEn,
            'image' => $imagePath,
            'published_at' => $request->published_at ?: now(),
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dipublikasikan!');
    }

    public function newsUpdate(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_id' => 'required|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:10240',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $news->image, 'uploads/news');
        $titleEn = $request->filled('title_en') ? $request->title_en : $request->title_id;
        $contentEn = $request->filled('content_en') ? $request->content_en : $request->content_id;

        $baseSlug = Str::slug($request->title_id);
        $slug = $baseSlug;
        $counter = 1;
        while (News::where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $news->update([
            'title_id' => $request->title_id,
            'title_en' => $titleEn,
            'slug' => $slug,
            'content_id' => $request->content_id,
            'content_en' => $contentEn,
            'image' => $imagePath,
            'published_at' => $request->published_at ?: $news->published_at,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function newsDelete($id)
    {
        $news = News::findOrFail($id);
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    // 2. Teams CRUD
    public function teamsIndex()
    {
        $teams = Team::orderBy('order')->get();
        return view('admin.teams.index', compact('teams'));
    }

    public function teamsStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role_id' => 'required',
            'role_en' => 'required',
            'type' => 'required',
            'photo' => 'required|image|max:2048',
            'order' => 'integer',
        ]);

        $photoPath = $this->handleImageUpload($request, 'photo');

        $type = $request->type === '__custom__' && $request->filled('custom_type')
            ? trim($request->custom_type)
            : $request->type;

        Team::create([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'role_en' => $request->role_en,
            'type' => $type,
            'photo' => $photoPath,
            'linkedin' => $request->linkedin,
            'instagram' => $request->instagram,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function teamsUpdate(Request $request, $id)
    {
        $team = Team::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'role_id' => 'required',
            'role_en' => 'required',
            'type' => 'required',
            'photo' => 'nullable|image|max:2048',
            'order' => 'integer',
        ]);

        $photoPath = $this->handleImageUpload($request, 'photo', $team->photo);

        $type = $request->type === '__custom__' && $request->filled('custom_type')
            ? trim($request->custom_type)
            : $request->type;

        $team->update([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'role_en' => $request->role_en,
            'type' => $type,
            'photo' => $photoPath,
            'linkedin' => $request->linkedin,
            'instagram' => $request->instagram,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil diperbarui.');
    }

    public function teamsDelete($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil dihapus.');
    }

    // 3. Programs CRUD
    public function programsIndex()
    {
        $programs = Program::orderBy('order')->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function programsStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'description_id' => 'required',
            'description_en' => 'required',
            'impact_value' => 'required',
            'impact_label_id' => 'required',
            'impact_label_en' => 'required',
            'image' => 'required|image|max:2048',
            'order' => 'integer',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image');

        Program::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'impact_value' => $request->impact_value,
            'impact_label_id' => $request->impact_label_id,
            'impact_label_en' => $request->impact_label_en,
            'image' => $imagePath,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function programsUpdate(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'description_id' => 'required',
            'description_en' => 'required',
            'impact_value' => 'required',
            'impact_label_id' => 'required',
            'impact_label_en' => 'required',
            'image' => 'nullable|image|max:2048',
            'order' => 'integer',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $program->image);

        $program->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'impact_value' => $request->impact_value,
            'impact_label_id' => $request->impact_label_id,
            'impact_label_en' => $request->impact_label_en,
            'image' => $imagePath,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function programsDelete($id)
    {
        $program = Program::findOrFail($id);
        $program->delete();
        return redirect()->route('admin.programs.index')->with('success', 'Proyek berhasil dihapus.');
    }

    // 4. Impacts CRUD
    public function impactsIndex()
    {
        $impacts = Impact::orderBy('order')->get();
        return view('admin.impacts.index', compact('impacts'));
    }

    public function impactsStore(Request $request)
    {
        $request->validate([
            'value' => 'required',
            'label_id' => 'required',
            'label_en' => 'required',
            'icon' => 'required',
            'order' => 'integer',
        ]);

        Impact::create([
            'value' => $request->value,
            'label_id' => $request->label_id,
            'label_en' => $request->label_en,
            'sublabel_id' => $request->sublabel_id,
            'sublabel_en' => $request->sublabel_en,
            'icon' => $request->icon,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.impacts.index')->with('success', 'Dampak berhasil ditambahkan.');
    }

    public function impactsUpdate(Request $request, $id)
    {
        $impact = Impact::findOrFail($id);
        $request->validate([
            'value' => 'required',
            'label_id' => 'required',
            'label_en' => 'required',
            'icon' => 'required',
            'order' => 'integer',
        ]);

        $impact->update([
            'value' => $request->value,
            'label_id' => $request->label_id,
            'label_en' => $request->label_en,
            'sublabel_id' => $request->sublabel_id,
            'sublabel_en' => $request->sublabel_en,
            'icon' => $request->icon,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.impacts.index')->with('success', 'Dampak berhasil diperbarui.');
    }

    public function impactsDelete($id)
    {
        $impact = Impact::findOrFail($id);
        $impact->delete();
        return redirect()->route('admin.impacts.index')->with('success', 'Dampak berhasil dihapus.');
    }

    // 5. Collaborators CRUD
    public function collaboratorsIndex()
    {
        $collaborators = Collaborator::orderBy('order')->get();
        return view('admin.collaborators.index', compact('collaborators'));
    }

    public function collaboratorsStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'category_en' => 'required',
            'logo' => 'required|image|max:2048',
            'order' => 'integer',
        ]);

        $logoPath = $this->handleImageUpload($request, 'logo');

        Collaborator::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'logo' => $logoPath,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.collaborators.index')->with('success', 'Kolaborator berhasil ditambahkan.');
    }

    public function collaboratorsUpdate(Request $request, $id)
    {
        $collaborator = Collaborator::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'category_en' => 'required',
            'logo' => 'nullable|image|max:2048',
            'order' => 'integer',
        ]);

        $logoPath = $this->handleImageUpload($request, 'logo', $collaborator->logo);

        $collaborator->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'logo' => $logoPath,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.collaborators.index')->with('success', 'Kolaborator berhasil diperbarui.');
    }

    public function collaboratorsDelete($id)
    {
        $collaborator = Collaborator::findOrFail($id);
        $collaborator->delete();
        return redirect()->route('admin.collaborators.index')->with('success', 'Kolaborator berhasil dihapus.');
    }

    // 6. Activities CRUD
    public function activitiesIndex()
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        return view('admin.activities.index', compact('activities'));
    }

    public function activitiesStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'date' => 'required|date',
            'location_id' => 'required',
            'location_en' => 'required',
            'description_id' => 'required',
            'description_en' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image');

        Activity::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'date' => $request->date,
            'location_id' => $request->location_id,
            'location_en' => $request->location_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function activitiesUpdate(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'date' => 'required|date',
            'location_id' => 'required',
            'location_en' => 'required',
            'description_id' => 'required',
            'description_en' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $activity->image);

        $activity->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'date' => $request->date,
            'location_id' => $request->location_id,
            'location_en' => $request->location_en,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function activitiesDelete($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();
        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    // 7. Galleries (Albums) CRUD
    public function galleriesIndex()
    {
        $galleries = Gallery::orderBy('event_date', 'desc')->orderBy('created_at', 'desc')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function galleriesStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'category_id' => 'required|string|max:100',
            'category_en' => 'nullable|string|max:100',
            'location_id' => 'nullable|string|max:150',
            'location_en' => 'nullable|string|max:150',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|max:3072',
            'photos.*' => 'nullable|image|max:3072',
            'photo_urls' => 'nullable|string',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image');

        $photos = [];
        if ($request->hasFile('photos')) {
            $compressor = app(FileCompressionService::class);
            foreach ($request->file('photos') as $file) {
                $photos[] = $compressor->storeCompressedImage($file, 'uploads/galleries');
            }
        }
        if ($request->filled('photo_urls')) {
            $urls = array_filter(array_map('trim', explode("\n", $request->photo_urls)));
            $photos = array_merge($photos, $urls);
        }

        if (empty($imagePath) && count($photos) > 0) {
            $imagePath = $photos[0];
        }

        if (empty($photos) && !empty($imagePath)) {
            $photos = [$imagePath];
        }

        Gallery::create([
            'slug' => $request->slug ?: \Illuminate\Support\Str::slug($request->title_id),
            'title_id' => $request->title_id,
            'title_en' => $request->title_en ?: $request->title_id,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en ?: $request->category_id,
            'location_id' => $request->location_id,
            'location_en' => $request->location_en ?: $request->location_id,
            'event_date' => $request->event_date ?: now(),
            'image' => $imagePath ?: '/images/gambar1.png',
            'photos' => $photos,
            'is_featured' => $request->has('is_featured') ? (bool)$request->is_featured : true,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Album foto kegiatan berhasil ditambahkan.');
    }

    public function galleriesUpdate(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'category_id' => 'required|string|max:100',
            'category_en' => 'nullable|string|max:100',
            'location_id' => 'nullable|string|max:150',
            'location_en' => 'nullable|string|max:150',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|max:3072',
            'photos.*' => 'nullable|image|max:3072',
            'photo_urls' => 'nullable|string',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $gallery->image);

        $photos = is_array($gallery->photos) ? $gallery->photos : [];
        if ($request->hasFile('photos')) {
            $compressor = app(FileCompressionService::class);
            foreach ($request->file('photos') as $file) {
                $photos[] = $compressor->storeCompressedImage($file, 'uploads/galleries');
            }
        }
        if ($request->filled('photo_urls')) {
            $urls = array_filter(array_map('trim', explode("\n", $request->photo_urls)));
            $photos = array_merge($photos, $urls);
        }

        if (empty($imagePath) && count($photos) > 0) {
            $imagePath = $photos[0];
        }

        $gallery->update([
            'slug' => $request->slug ?: ($gallery->slug ?: \Illuminate\Support\Str::slug($request->title_id)),
            'title_id' => $request->title_id,
            'title_en' => $request->title_en ?: $request->title_id,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en ?: $request->category_id,
            'location_id' => $request->location_id,
            'location_en' => $request->location_en ?: $request->location_id,
            'event_date' => $request->event_date ?: $gallery->event_date,
            'image' => $imagePath ?: $gallery->image,
            'photos' => array_values(array_unique($photos)),
            'is_featured' => $request->has('is_featured') ? (bool)$request->is_featured : $gallery->is_featured,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Album foto kegiatan berhasil diperbarui.');
    }

    public function galleriesDelete($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }

    // Sliders CRUD
    public function slidersIndex()
    {
        $sliders = Slider::orderBy('order')->orderBy('id', 'desc')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function slidersStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'subtitle_id' => 'nullable|string',
            'subtitle_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_url' => 'nullable|string',
            'button_text_id' => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->handleImageUpload($request, 'image');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->image_url);
        } else {
            $imagePath = '/images/gambar1.png';
        }

        Slider::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'subtitle_id' => $request->subtitle_id,
            'subtitle_en' => $request->subtitle_en,
            'image' => $imagePath,
            'button_text_id' => $request->button_text_id ?: 'Bergabung Sekarang',
            'button_text_en' => $request->button_text_en ?: 'Join Us Now',
            'button_url' => $request->button_url ?: '#dukung',
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slide banner berhasil ditambahkan.');
    }

    public function slidersUpdate(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'subtitle_id' => 'nullable|string',
            'subtitle_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_url' => 'nullable|string',
            'button_text_id' => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $imagePath = $slider->image;
        if ($request->hasFile('image')) {
            $imagePath = $this->handleImageUpload($request, 'image', $slider->image);
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->image_url);
        }

        $slider->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'subtitle_id' => $request->subtitle_id,
            'subtitle_en' => $request->subtitle_en,
            'image' => $imagePath,
            'button_text_id' => $request->button_text_id ?: 'Bergabung Sekarang',
            'button_text_en' => $request->button_text_en ?: 'Join Us Now',
            'button_url' => $request->button_url ?: '#dukung',
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : false,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slide banner berhasil diperbarui.');
    }

    public function slidersToggle($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();

        $statusText = $slider->is_active ? 'Aktif (Tampil di Beranda)' : 'Nonaktif (Disembunyikan)';
        return redirect()->route('admin.sliders.index')->with('success', "Status slide '{$slider->title_id}' berhasil diubah menjadi: {$statusText}");
    }

    public function slidersDelete($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Slide banner berhasil dihapus.');
    }

    // Documents & Library CRUD
    public function documentsIndex()
    {
        $documents = Document::withCount('downloads')->orderBy('order')->orderBy('id', 'desc')->get();
        return view('admin.documents.index', compact('documents'));
    }

    public function documentsStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'file_url' => 'nullable|string|max:1000',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:51200',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
            'file_size' => 'nullable|string|max:50',
            'file_type' => 'nullable|string|max:20',
            'year' => 'nullable|string|max:10',
            'order' => 'nullable|integer',
        ], [
            'title_id.required' => 'Judul dokumen wajib diisi.',
            'category.required' => 'Kategori dokumen wajib dipilih atau diisi.',
        ]);

        if (empty($request->file_url) && !$request->hasFile('file_upload')) {
            return back()->withInput()->withErrors(['file_url' => 'Mohon sediakan tautan unduhan (Google Drive / Cloud) atau unggah berkas dokumen.']);
        }

        $coverPath = $this->handleImageUpload($request, 'cover_image');

        $fileUrl = $request->file_url;
        $fileSize = $request->file_size;
        $fileType = $request->file_type ?: 'PDF';

        if ($request->hasFile('file_upload')) {
            $compressed = app(FileCompressionService::class)->storeCompressedDocument($request->file('file_upload'), 'documents');
            $fileUrl = $compressed['url'];

            if (empty($fileSize)) {
                $fileSize = $compressed['size'];
            }
            if (empty($request->file_type)) {
                $fileType = $compressed['type'];
            }
        }

        Document::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'category' => $request->category,
            'cover_image' => $coverPath,
            'file_url' => $fileUrl,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'year' => $request->year ?: date('Y'),
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
        ]);

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen pustaka berhasil ditambahkan.');
    }

    public function documentsUpdate(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'file_url' => 'nullable|string|max:1000',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:51200',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
            'file_size' => 'nullable|string|max:50',
            'file_type' => 'nullable|string|max:20',
            'year' => 'nullable|string|max:10',
            'order' => 'nullable|integer',
        ]);

        $coverPath = $document->cover_image;
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->handleImageUpload($request, 'cover_image', $document->cover_image);
        }

        $fileUrl = $request->file_url ?: $document->file_url;
        $fileSize = $request->file_size ?: $document->file_size;
        $fileType = $request->file_type ?: ($document->file_type ?: 'PDF');

        if ($request->hasFile('file_upload')) {
            $compressed = app(FileCompressionService::class)->storeCompressedDocument($request->file('file_upload'), 'documents');
            $fileUrl = $compressed['url'];

            if (empty($request->file_size)) {
                $fileSize = $compressed['size'];
            }
            if (empty($request->file_type)) {
                $fileType = $compressed['type'];
            }
        }

        $document->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'category' => $request->category,
            'cover_image' => $coverPath,
            'file_url' => $fileUrl,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'year' => $request->year ?: date('Y'),
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
        ]);

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen pustaka berhasil diperbarui.');
    }

    public function documentsDelete($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();
        return redirect()->route('admin.documents.index')->with('success', 'Dokumen pustaka berhasil dihapus.');
    }

    // Document Downloads Tracking
    public function documentDownloads(Request $request)
    {
        $query = DocumentDownload::with('document')->orderBy('downloaded_at', 'desc');

        if ($request->has('document_id') && !empty($request->document_id)) {
            $query->where('document_id', $request->document_id);
        }

        if ($request->has('search') && !empty($request->search)) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('email', 'like', "%{$term}%")
                  ->orWhere('name', 'like', "%{$term}%")
                  ->orWhere('institution', 'like', "%{$term}%")
                  ->orWhere('ip_address', 'like', "%{$term}%");
            });
        }

        $downloads = $query->paginate(25);
        $documents = Document::orderBy('title_id')->get();

        $stats = [
            'total_downloads' => DocumentDownload::count(),
            'unique_emails' => DocumentDownload::distinct('email')->count('email'),
            'this_month' => DocumentDownload::whereMonth('downloaded_at', now()->month)
                                            ->whereYear('downloaded_at', now()->year)
                                            ->count(),
            'top_document' => Document::orderBy('download_count', 'desc')->first(),
        ];

        return view('admin.documents.downloads', compact('downloads', 'documents', 'stats'));
    }

    public function documentDownloadDelete($id)
    {
        $log = DocumentDownload::findOrFail($id);
        $log->delete();
        return back()->with('success', 'Log unduhan berhasil dihapus.');
    }
}
