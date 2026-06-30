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
            'news' => News::count(),
            'teams' => Team::count(),
            'programs' => Program::count(),
            'impacts' => Impact::count(),
            'collaborators' => Collaborator::count(),
            'activities' => Activity::count(),
            'galleries' => Gallery::count(),
        ];
        return view('admin.dashboard', compact('counts'));
    }

    // Helpers
    private function handleImageUpload(Request $request, $fieldName, $currentPath = null)
    {
        if ($request->hasFile($fieldName)) {
            $request->validate([
                $fieldName => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048' // max 2MB
            ], [
                "$fieldName.max" => "Ukuran gambar tidak boleh melebihi 2MB.",
                "$fieldName.image" => "Berkas harus berupa gambar."
            ]);

            $file = $request->file($fieldName);
            $path = $file->store('uploads', 'public');
            return '/storage/' . $path;
        }
        return $currentPath;
    }

    // 1. News CRUD
    public function newsIndex()
    {
        $news = News::orderBy('published_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function newsStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'content_id' => 'required',
            'content_en' => 'required',
            'image' => 'required|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image');

        News::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'slug' => Str::slug($request->title_en),
            'content_id' => $request->content_id,
            'content_en' => $request->content_en,
            'image' => $imagePath,
            'published_at' => now(),
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function newsUpdate(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'content_id' => 'required',
            'content_en' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $news->image);

        $news->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'slug' => Str::slug($request->title_en),
            'content_id' => $request->content_id,
            'content_en' => $request->content_en,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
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

        Team::create([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'role_en' => $request->role_en,
            'type' => $request->type,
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

        $team->update([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'role_en' => $request->role_en,
            'type' => $request->type,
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

    // 7. Galleries CRUD
    public function galleriesIndex()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function galleriesStore(Request $request)
    {
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'category_id' => 'required',
            'category_en' => 'required',
            'image' => 'required|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image');

        Gallery::create([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en,
            'image' => $imagePath,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function galleriesUpdate(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $request->validate([
            'title_id' => 'required',
            'title_en' => 'required',
            'category_id' => 'required',
            'category_en' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->handleImageUpload($request, 'image', $gallery->image);

        $gallery->update([
            'title_id' => $request->title_id,
            'title_en' => $request->title_en,
            'category_id' => $request->category_id,
            'category_en' => $request->category_en,
            'image' => $imagePath,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function galleriesDelete($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}
