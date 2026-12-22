<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\Models\ContactMessage;

class PublicController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('order')->get();
        $impacts = Impact::orderBy('order')->get();
        $programs = Program::orderBy('order')->get();
        $collaborators = Collaborator::orderBy('order')->get();
        $featuredAlbums = Gallery::orderBy('event_date', 'desc')->take(4)->get();
        $news = News::orderBy('published_at', 'desc')->take(3)->get();
        
        return view('welcome', compact('sliders', 'impacts', 'programs', 'collaborators', 'featuredAlbums', 'news'));
    }

    public function tentang()
    {
        return view('public.tentang');
    }

    public function mitra()
    {
        $collaborators = Collaborator::orderBy('order')->get();
        return view('public.mitra', compact('collaborators'));
    }

    public function tim()
    {
        $teams = Team::orderBy('order')->get();
        return view('public.tim', compact('teams'));
    }

    public function kontak()
    {
        return view('public.kontak');
    }

    public function kontakSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:100',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('public.kontak')->with('success', app()->getLocale() === 'en' 
            ? 'Thank you! Your message has been sent to WAnA. We will get back to you shortly.' 
            : 'Terima kasih! Pesan Anda telah terkirim ke sekretariat WAnA. Kami akan segera menghubungi Anda.');
    }

    public function program()
    {
        $programs = Program::orderBy('order')->get();
        $impacts = Impact::orderBy('order')->get();
        return view('public.program', compact('programs', 'impacts'));
    }

    public function kegiatan()
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        return view('public.kegiatan', compact('activities'));
    }

    public function galeriIndex(Request $request)
    {
        $query = Gallery::orderBy('event_date', 'desc')->orderBy('id', 'desc');
        
        if ($request->filled('category')) {
            $cat = $request->category;
            $query->where(function ($q) use ($cat) {
                $q->where('category_id', $cat)->orWhere('category_en', $cat);
            });
        }
        
        $albums = $query->get();
        $categories = Gallery::select('category_id', 'category_en')->distinct()->get();

        return view('public.galeri.index', compact('albums', 'categories'));
    }

    public function galeriShow($slug)
    {
        $album = Gallery::where('slug', $slug)->firstOrFail();
        $otherAlbums = Gallery::where('id', '!=', $album->id)->orderBy('event_date', 'desc')->take(3)->get();
        
        return view('public.galeri.show', compact('album', 'otherAlbums'));
    }

    // Backwards-compatible methods
    public function timMitra()
    {
        return redirect()->route('public.mitra');
    }

    public function kegiatanGaleri()
    {
        return redirect()->route('public.galeri.index');
    }

    public function beritaIndex()
    {
        $news = News::orderBy('published_at', 'desc')->paginate(6);
        return view('public.berita.index', compact('news'));
    }

    public function beritaShow($slug)
    {
        $article = News::where('slug', $slug)->firstOrFail();
        $article->increment('views');
        $recentNews = News::where('id', '!=', $article->id)->orderBy('published_at', 'desc')->take(3)->get();
        
        return view('public.berita.show', compact('article', 'recentNews'));
    }

    public function perpustakaan(Request $request)
    {
        $activeCategory = $request->get('category');
        $search = $request->get('q');

        $categories = Document::where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $query = Document::where('is_active', true);

        if (!empty($activeCategory) && $activeCategory !== 'all') {
            $query->where('category', $activeCategory);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title_id', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('description_id', 'like', "%{$search}%")
                  ->orWhere('description_en', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $documents = $query->orderBy('order')->orderBy('id', 'desc')->get();

        return view('public.perpustakaan', compact('documents', 'categories', 'activeCategory', 'search'));
    }

    public function perpustakaanDownload(Request $request, $id)
    {
        $document = Document::where('is_active', true)->findOrFail($id);

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'institution' => 'nullable|string|max:255',
        ], [
            'email.required' => 'Mohon masukkan alamat email Anda untuk mengunduh dokumen.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        // Track download
        DocumentDownload::create([
            'document_id' => $document->id,
            'email' => strtolower(trim($validated['email'])),
            'name' => $validated['name'] ?? null,
            'institution' => $validated['institution'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'downloaded_at' => now(),
        ]);

        // Increment download count
        $document->increment('download_count');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Tautan unduhan dokumen telah berhasil disiapkan.',
                'download_url' => $document->file_url,
                'document_title' => $document->title,
            ]);
        }

        return redirect($document->file_url);
    }
}
