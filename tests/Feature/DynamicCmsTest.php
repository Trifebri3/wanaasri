<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\PageSection;
use App\Models\PageVisit;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DynamicCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteSettingSeeder::class);
    }

    public function test_public_pages_render_and_track_visits(): void
    {
        $paths = ['/', '/tentang', '/program', '/mitra', '/tim', '/kegiatan', '/galeri', '/berita', '/perpustakaan', '/kontak'];

        foreach ($paths as $path) {
            $response = $this->get($path);
            $response->assertStatus(200);
        }

        $this->assertGreaterThanOrEqual(count($paths), PageVisit::count());
    }

    public function test_admin_four_menus_and_dynamic_updates_work(): void
    {
        $admin = User::factory()->create();

        // Check all 4 menus render 200
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/appearance')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/appearance?tab=headers')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/appearance?tab=sections')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/content')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/content?tab=home_content')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/content?tab=tentang_content')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/content?tab=kontak_content')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/news')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/analytics')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/analytics/messages')->assertStatus(200);

        // 1. Update theme color & page title via Menu 1 (Set Tampilan Web)
        $this->actingAs($admin)->post('/admin/appearance', [
            'tab' => 'theme',
            'settings' => [
                'primary_color' => '#1b4332',
                'accent_color' => '#e76f51',
            ],
        ])->assertRedirect();

        $this->assertEquals('#1b4332', SiteSetting::getValue('primary_color'));
        $this->get('/')->assertSee('#1b4332', false);

        // 2. Add a dynamic content block via Menu 2 (Konten Web)
        $this->actingAs($admin)->post('/admin/content/sections', [
            'page' => 'home',
            'layout_type' => 'rich_text',
            'title_id' => 'Blok Konten Dinamis Uji Coba',
            'content_id' => 'Ini adalah konten yang ditambahkan langsung dari panel admin.',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('page_sections', ['title_id' => 'Blok Konten Dinamis Uji Coba']);
        $this->get('/')->assertSee('Blok Konten Dinamis Uji Coba');

        // 3. Submit contact form and verify it is stored for Menu 4 (Analisis)
        $this->post('/kontak', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => 'Universitas Syiah Kuala',
            'subject' => 'Kolaborasi Riset',
            'message' => 'Halo WAnA, kami tertarik berkolaborasi.',
        ])->assertRedirect();

        $this->assertEquals(1, ContactMessage::count());
    }

    public function test_all_uploaded_images_and_documents_are_automatically_compressed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        // 1. Upload oversized PNG (2400x1600) to Dynamic Section -> must compress to WebP & resize <= 1600px
        $largePng = UploadedFile::fake()->image('hero-photo.png', 2400, 1600);
        $this->actingAs($admin)->post('/admin/content/sections', [
            'page' => 'home',
            'layout_type' => 'image_showcase',
            'title_id' => 'Uji Kompresi Gambar',
            'image' => $largePng,
            'is_active' => '1',
        ])->assertRedirect();

        $section = PageSection::where('title_id', 'Uji Kompresi Gambar')->firstOrFail();
        $this->assertStringEndsWith('.webp', $section->image);
        $relativeImg = ltrim(str_replace('/storage/', '', $section->image), '/');
        Storage::disk('public')->assertExists($relativeImg);

        [$w, $h] = getimagesize(Storage::disk('public')->path($relativeImg));
        $this->assertLessThanOrEqual(1600, $w);
        $this->assertLessThanOrEqual(1600, $h);

        // 2. Upload PDF document -> must be compressed to .zip
        $pdfContent = str_repeat("%PDF-1.4 Laporan Tahunan WAnA Konservasi Alam Aceh\n", 500);
        $pdfFile = UploadedFile::fake()->createWithContent('laporan-tahunan.pdf', $pdfContent);

        $this->actingAs($admin)->post('/admin/documents', [
            'title_id' => 'Laporan Tahunan 2026',
            'category' => 'Laporan Tahunan',
            'file_upload' => $pdfFile,
        ])->assertRedirect();

        $doc = \App\Models\Document::where('title_id', 'Laporan Tahunan 2026')->firstOrFail();
        $this->assertStringEndsWith('.zip', $doc->file_url);
        $this->assertEquals('ZIP (PDF)', $doc->file_type);
        $relativeDoc = ltrim(str_replace('/storage/', '', $doc->file_url), '/');
        Storage::disk('public')->assertExists($relativeDoc);
        $this->assertLessThan(strlen($pdfContent), Storage::disk('public')->size($relativeDoc));
    }
}
