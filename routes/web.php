<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\AdminController;

// 1. Language Toggle Route
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// 2. Public Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('public.tentang');
Route::get('/mitra', [PublicController::class, 'mitra'])->name('public.mitra');
Route::get('/tim', [PublicController::class, 'tim'])->name('public.tim');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');
Route::post('/kontak', [PublicController::class, 'kontakSubmit'])->name('public.kontak.submit');

Route::get('/program', [PublicController::class, 'program'])->name('public.program');
Route::get('/kegiatan', [PublicController::class, 'kegiatan'])->name('public.kegiatan');
Route::get('/galeri', [PublicController::class, 'galeriIndex'])->name('public.galeri.index');
Route::get('/galeri/{slug}', [PublicController::class, 'galeriShow'])->name('public.galeri.show');

// Legacy routes redirected or kept for compatibility
Route::get('/tim-mitra', [PublicController::class, 'timMitra'])->name('public.tim-mitra');
Route::get('/kegiatan-galeri', [PublicController::class, 'kegiatanGaleri'])->name('public.kegiatan-galeri');

Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('public.berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::get('/perpustakaan', [PublicController::class, 'perpustakaan'])->name('public.perpustakaan');
Route::post('/perpustakaan/download/{id}', [PublicController::class, 'perpustakaanDownload'])->name('public.perpustakaan.download');

// 3. Admin Authentication Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// 4. Protected Admin Dashboard Routes
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // News CRUD
    Route::get('/news', [AdminController::class, 'newsIndex'])->name('admin.news.index');
    Route::post('/news', [AdminController::class, 'newsStore'])->name('admin.news.store');
    Route::post('/news/update/{id}', [AdminController::class, 'newsUpdate'])->name('admin.news.update');
    Route::get('/news/delete/{id}', [AdminController::class, 'newsDelete'])->name('admin.news.delete');

    // Teams CRUD
    Route::get('/teams', [AdminController::class, 'teamsIndex'])->name('admin.teams.index');
    Route::post('/teams', [AdminController::class, 'teamsStore'])->name('admin.teams.store');
    Route::post('/teams/update/{id}', [AdminController::class, 'teamsUpdate'])->name('admin.teams.update');
    Route::get('/teams/delete/{id}', [AdminController::class, 'teamsDelete'])->name('admin.teams.delete');

    // Programs CRUD
    Route::get('/programs', [AdminController::class, 'programsIndex'])->name('admin.programs.index');
    Route::post('/programs', [AdminController::class, 'programsStore'])->name('admin.programs.store');
    Route::post('/programs/update/{id}', [AdminController::class, 'programsUpdate'])->name('admin.programs.update');
    Route::get('/programs/delete/{id}', [AdminController::class, 'programsDelete'])->name('admin.programs.delete');

    // Impacts CRUD
    Route::get('/impacts', [AdminController::class, 'impactsIndex'])->name('admin.impacts.index');
    Route::post('/impacts', [AdminController::class, 'impactsStore'])->name('admin.impacts.store');
    Route::post('/impacts/update/{id}', [AdminController::class, 'impactsUpdate'])->name('admin.impacts.update');
    Route::get('/impacts/delete/{id}', [AdminController::class, 'impactsDelete'])->name('admin.impacts.delete');

    // Collaborators CRUD
    Route::get('/collaborators', [AdminController::class, 'collaboratorsIndex'])->name('admin.collaborators.index');
    Route::post('/collaborators', [AdminController::class, 'collaboratorsStore'])->name('admin.collaborators.store');
    Route::post('/collaborators/update/{id}', [AdminController::class, 'collaboratorsUpdate'])->name('admin.collaborators.update');
    Route::get('/collaborators/delete/{id}', [AdminController::class, 'collaboratorsDelete'])->name('admin.collaborators.delete');

    // Activities CRUD
    Route::get('/activities', [AdminController::class, 'activitiesIndex'])->name('admin.activities.index');
    Route::post('/activities', [AdminController::class, 'activitiesStore'])->name('admin.activities.store');
    Route::post('/activities/update/{id}', [AdminController::class, 'activitiesUpdate'])->name('admin.activities.update');
    Route::get('/activities/delete/{id}', [AdminController::class, 'activitiesDelete'])->name('admin.activities.delete');

    // Galleries CRUD
    Route::get('/galleries', [AdminController::class, 'galleriesIndex'])->name('admin.galleries.index');
    Route::post('/galleries', [AdminController::class, 'galleriesStore'])->name('admin.galleries.store');
    Route::post('/galleries/update/{id}', [AdminController::class, 'galleriesUpdate'])->name('admin.galleries.update');
    Route::get('/galleries/delete/{id}', [AdminController::class, 'galleriesDelete'])->name('admin.galleries.delete');

    // Sliders CRUD
    Route::get('/sliders', [AdminController::class, 'slidersIndex'])->name('admin.sliders.index');
    Route::post('/sliders', [AdminController::class, 'slidersStore'])->name('admin.sliders.store');
    Route::post('/sliders/update/{id}', [AdminController::class, 'slidersUpdate'])->name('admin.sliders.update');
    Route::get('/sliders/toggle/{id}', [AdminController::class, 'slidersToggle'])->name('admin.sliders.toggle');
    Route::get('/sliders/delete/{id}', [AdminController::class, 'slidersDelete'])->name('admin.sliders.delete');

    // Documents & Library CRUD + Tracking
    Route::get('/documents', [AdminController::class, 'documentsIndex'])->name('admin.documents.index');
    Route::post('/documents', [AdminController::class, 'documentsStore'])->name('admin.documents.store');
    Route::post('/documents/update/{id}', [AdminController::class, 'documentsUpdate'])->name('admin.documents.update');
    Route::get('/documents/delete/{id}', [AdminController::class, 'documentsDelete'])->name('admin.documents.delete');
    Route::get('/documents/downloads', [AdminController::class, 'documentDownloads'])->name('admin.documents.downloads');
    Route::get('/documents/downloads/delete/{id}', [AdminController::class, 'documentDownloadDelete'])->name('admin.documents.downloads.delete');
});
