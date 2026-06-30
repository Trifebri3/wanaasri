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

class PublicController extends Controller
{
    public function index()
    {
        $impacts = Impact::orderBy('order')->get();
        $programs = Program::orderBy('order')->get();
        $latestNews = News::orderBy('published_at', 'desc')->take(3)->get();
        
        return view('welcome', compact('impacts', 'programs', 'latestNews'));
    }

    public function timMitra()
    {
        $teams = Team::orderBy('order')->get();
        $collaborators = Collaborator::orderBy('order')->get();
        
        return view('public.tim-mitra', compact('teams', 'collaborators'));
    }

    public function kegiatanGaleri()
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        
        return view('public.kegiatan-galeri', compact('activities', 'galleries'));
    }

    public function beritaIndex()
    {
        $news = News::orderBy('published_at', 'desc')->paginate(6);
        return view('public.berita.index', compact('news'));
    }

    public function beritaShow($slug)
    {
        $article = News::where('slug', $slug)->firstOrFail();
        $recentNews = News::where('id', '!=', $article->id)->orderBy('published_at', 'desc')->take(3)->get();
        
        return view('public.berita.show', compact('article', 'recentNews'));
    }
}
