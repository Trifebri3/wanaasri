<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // === 1. THEME & APPEARANCE (SET TAMPILAN WEB) ===
            ['key' => 'site_title', 'group' => 'theme', 'label' => 'Judul Website (Browser Tab)', 'type' => 'text', 'value_id' => 'WAnA - Warna Asri Untuk Alam', 'value_en' => 'WAnA - Warna Asri Untuk Alam'],
            ['key' => 'meta_description', 'group' => 'theme', 'label' => 'Meta Deskripsi SEO', 'type' => 'textarea', 'value_id' => 'Warna Asri Untuk Alam (WAnA) - Gerakan anak muda Aceh untuk pelestarian alam dan pemberdayaan komunitas.', 'value_en' => 'Warna Asri Untuk Alam (WAnA) - Youth movement for nature conservation and community empowerment.'],
            ['key' => 'primary_color', 'group' => 'theme', 'label' => 'Warna Utama (Primary)', 'type' => 'color', 'value_id' => '#365e3e', 'value_en' => null],
            ['key' => 'primary_dark_color', 'group' => 'theme', 'label' => 'Warna Utama Gelap (Hover)', 'type' => 'color', 'value_id' => '#28462e', 'value_en' => null],
            ['key' => 'accent_color', 'group' => 'theme', 'label' => 'Warna Aksen / Highlight', 'type' => 'color', 'value_id' => '#d97d25', 'value_en' => null],
            ['key' => 'body_bg_color', 'group' => 'theme', 'label' => 'Warna Background Utama', 'type' => 'color', 'value_id' => '#ffffff', 'value_en' => null],
            ['key' => 'section_alt_bg_color', 'group' => 'theme', 'label' => 'Warna Background Section Alternatif', 'type' => 'color', 'value_id' => '#fafbfa', 'value_en' => null],
            ['key' => 'text_color', 'group' => 'theme', 'label' => 'Warna Teks Konten', 'type' => 'color', 'value_id' => '#4b5563', 'value_en' => null],
            ['key' => 'heading_color', 'group' => 'theme', 'label' => 'Warna Judul (Heading)', 'type' => 'color', 'value_id' => '#365e3e', 'value_en' => null],
            ['key' => 'font_family', 'group' => 'theme', 'label' => 'Jenis Huruf (Font)', 'type' => 'select', 'value_id' => 'Plus Jakarta Sans', 'value_en' => null],
            ['key' => 'hero_height', 'group' => 'theme', 'label' => 'Tinggi Hero Slider Beranda', 'type' => 'select', 'value_id' => '720px', 'value_en' => null],
            ['key' => 'hero_overlay_opacity', 'group' => 'theme', 'label' => 'Kegelapan Overlay Hero (%)', 'type' => 'number', 'value_id' => '80', 'value_en' => null],
            ['key' => 'default_hero_bg', 'group' => 'theme', 'label' => 'Background Hero Default', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],
            ['key' => 'custom_css', 'group' => 'theme', 'label' => 'CSS Kustom Tambahan', 'type' => 'textarea', 'value_id' => '', 'value_en' => null],

            // === 2. PAGE HEADERS (JUDUL & BACKGROUND TIAP HALAMAN) ===
            ['key' => 'tentang_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Tentang', 'type' => 'text', 'value_id' => 'Apa Itu WAnA', 'value_en' => 'About WAnA'],
            ['key' => 'tentang_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Tentang', 'type' => 'text', 'value_id' => 'Warna Asri Untuk Alam', 'value_en' => 'Standing for Environmental Action'],
            ['key' => 'tentang_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Tentang', 'type' => 'textarea', 'value_id' => 'Gerakan kolaboratif pemuda dan masyarakat lokal untuk melindungi keanekaragaman hayati serta menciptakan keharmonisan berkelanjutan bersama alam.', 'value_en' => 'A collaborative movement uniting young leaders and local communities to protect biodiversity and build sustainable harmony with nature.'],
            ['key' => 'tentang_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Tentang', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'program_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Program', 'type' => 'text', 'value_id' => 'Arah & Fokus Intervensi', 'value_en' => 'Strategic Direction'],
            ['key' => 'program_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Program', 'type' => 'text', 'value_id' => 'Program & 5 Fokus Isu Utama WAnA', 'value_en' => 'Programs & Strategic Pillars'],
            ['key' => 'program_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Program', 'type' => 'textarea', 'value_id' => 'Menjawab tantangan ekologis kritis melalui kepemimpinan orang muda, intervensi aksi lapangan berbasis sains, serta kemitraan multipihak di bumi Aceh.', 'value_en' => 'Addressing critical ecological challenges through youth leadership, science-grounded field interventions, and grassroots community partnerships across Aceh.'],
            ['key' => 'program_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Program', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'mitra_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Mitra', 'type' => 'text', 'value_id' => 'Jejaring Kolaboratif', 'value_en' => 'Collaborative Network'],
            ['key' => 'mitra_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Mitra', 'type' => 'text', 'value_id' => 'Mitra & Kolaborator WAnA', 'value_en' => 'Our Partners & Allies'],
            ['key' => 'mitra_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Mitra', 'type' => 'textarea', 'value_id' => 'Menjaga kelestarian alam adalah ikhtiar kolektif. Kami berjalan berdampingan bersama komunitas akar rumput, lembaga riset, masyarakat adat, dan mitra strategis.', 'value_en' => 'Conserving nature is an expansive shared endeavor. We work alongside grassroots communities, research bodies, civil society, and responsible partners.'],
            ['key' => 'mitra_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Mitra', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'tim_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Tim', 'type' => 'text', 'value_id' => 'Penggerak di Balik Layar', 'value_en' => 'Meet the Team'],
            ['key' => 'tim_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Tim', 'type' => 'text', 'value_id' => 'Tim & Penggerak Muda WAnA', 'value_en' => 'The People Behind WAnA'],
            ['key' => 'tim_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Tim', 'type' => 'textarea', 'value_id' => 'Para pegiat konservasi, pendidik alam, peneliti lapangan, dan pemuda penggerak yang mendedikasikan energi demi kelestarian bumi.', 'value_en' => 'Dedicated conservationists, educators, field researchers, and community champions working tirelessly on the frontlines.'],
            ['key' => 'tim_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Tim', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'kegiatan_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Kegiatan', 'type' => 'text', 'value_id' => 'Rekam Jejak Operasional', 'value_en' => 'Field Timeline'],
            ['key' => 'kegiatan_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Kegiatan', 'type' => 'text', 'value_id' => 'Kegiatan & Aksi Nyata Lapangan', 'value_en' => 'Milestones & Field Actions'],
            ['key' => 'kegiatan_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Kegiatan', 'type' => 'textarea', 'value_id' => 'Catatan kronologis rangkaian aksi konservasi lapangan, dialog masyarakat, dan inisiatif nyata yang dijalankan oleh WAnA bersama para pemuda.', 'value_en' => 'A chronological record of ground-level conservation efforts, community dialogues, and environmental actions led by WAnA.'],
            ['key' => 'kegiatan_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Kegiatan', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'galeri_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Galeri', 'type' => 'text', 'value_id' => 'Dokumentasi Aksi Nyata', 'value_en' => 'WAnA Visual Albums'],
            ['key' => 'galeri_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Galeri', 'type' => 'text', 'value_id' => 'Galeri Album Foto Kegiatan', 'value_en' => 'Photo Albums & Field Actions'],
            ['key' => 'galeri_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Galeri', 'type' => 'textarea', 'value_id' => 'Jelajahi rangkuman visual dari setiap aksi restorasi, penanaman mangrove, edukasi sekolah alam, dan kampanye satwa liar oleh anak muda.', 'value_en' => 'Explore captured visual moments from every conservation initiative, mangrove planting, youth education, and wildlife campaign in the field.'],

            ['key' => 'berita_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Berita', 'type' => 'text', 'value_id' => 'Pusat Informasi & Opini', 'value_en' => 'News & Editorial'],
            ['key' => 'berita_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Berita', 'type' => 'text', 'value_id' => 'Pusat Berita & Informasi', 'value_en' => 'News & Media Center'],
            ['key' => 'berita_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Berita', 'type' => 'textarea', 'value_id' => 'Kumpulan artikel, rilis media, dan laporan terkini dari lapangan mengenai aksi pelestarian hutan WAnA.', 'value_en' => 'Read articles, reports, and coverage about our environmental movements and projects.'],
            ['key' => 'berita_hero_bg', 'group' => 'page_headers', 'label' => 'Background Hero Berita', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            ['key' => 'perpustakaan_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Perpustakaan', 'type' => 'text', 'value_id' => 'Pusat Publikasi & Pengetahuan', 'value_en' => 'Knowledge & Publications'],
            ['key' => 'perpustakaan_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Perpustakaan', 'type' => 'text', 'value_id' => 'Perpustakaan & Dokumen WAnA', 'value_en' => 'WAnA Digital Library'],
            ['key' => 'perpustakaan_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Perpustakaan', 'type' => 'textarea', 'value_id' => 'Arsip laporan tahunan, panduan konservasi lapangan, kajian ilmiah, dan dokumen resmi yang dirilis oleh gerakan Warna Asri Untuk Alam.', 'value_en' => 'Official reports, conservation guides, scientific factsheets, and educational publications released by Warna Asri Untuk Alam.'],

            ['key' => 'kontak_hero_badge', 'group' => 'page_headers', 'label' => 'Badge Hero Kontak', 'type' => 'text', 'value_id' => 'Terhubung Bersama WAnA', 'value_en' => 'Get In Touch'],
            ['key' => 'kontak_hero_title', 'group' => 'page_headers', 'label' => 'Judul Hero Kontak', 'type' => 'text', 'value_id' => 'Hubungi Kami', 'value_en' => 'Contact Us'],
            ['key' => 'kontak_hero_subtitle', 'group' => 'page_headers', 'label' => 'Subjudul Hero Kontak', 'type' => 'textarea', 'value_id' => 'Kami terbuka untuk dialog, inisiasi kemitraan strategis, kolaborasi riset, serta dukungan gerakan konservasi berbasis alam bersama Anda.', 'value_en' => 'We welcome inquiries, collaboration proposals, scientific research partnerships, and community initiatives.'],

            // === 3. HOME SECTIONS CONTENT ===
            ['key' => 'home_about_show', 'group' => 'home_content', 'label' => 'Tampilkan Section Tentang di Beranda', 'type' => 'boolean', 'value_id' => '1', 'value_en' => null],
            ['key' => 'home_about_badge', 'group' => 'home_content', 'label' => 'Badge Section 2 Beranda', 'type' => 'text', 'value_id' => 'GERAKAN BERBASIS ALAM', 'value_en' => 'NATURE-BASED MOVEMENT'],
            ['key' => 'home_about_title', 'group' => 'home_content', 'label' => 'Judul Section 2 Beranda', 'type' => 'text', 'value_id' => 'Membangun Gerakan Konservasi Berbasis Alam', 'value_en' => 'Building a Nature-Based Conservation Movement'],
            ['key' => 'home_about_desc', 'group' => 'home_content', 'label' => 'Deskripsi Section 2 Beranda', 'type' => 'textarea', 'value_id' => 'WAnA (Warna Asri untuk Alam) adalah sebuah gerakan kolektif orang muda yang bertujuan untuk mempercepat pemulihan ekosistem, perlindungan satwa liar, dan pembangunan berkelanjutan di Indonesia. Melalui pendekatan kolaboratif multipihak yang mengedepankan kearifan lokal, WAnA mendorong pergerakan nyata untuk menjaga kelestarian hutan, lahan gambut, pesisir, serta kesejahteraan masyarakat adat sekitar.', 'value_en' => 'WAnA (Warna Asri untuk Alam) is a youth collective movement accelerating ecosystem restoration, wildlife protection, and sustainable community development in Indonesia.'],
            ['key' => 'home_about_img_1', 'group' => 'home_content', 'label' => 'Foto Kolase 1 (Utama)', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],
            ['key' => 'home_about_img_1_tag', 'group' => 'home_content', 'label' => 'Tag Foto 1', 'type' => 'text', 'value_id' => 'Lanskap Alami', 'value_en' => 'Natural Landscape'],
            ['key' => 'home_about_img_1_title', 'group' => 'home_content', 'label' => 'Judul Foto 1', 'type' => 'text', 'value_id' => 'Perlindungan Satwa Liar & Hutan Tropis', 'value_en' => 'Wildlife & Tropical Forest Protection'],
            ['key' => 'home_about_img_2', 'group' => 'home_content', 'label' => 'Foto Kolase 2 (Kanan Atas)', 'type' => 'image', 'value_id' => '/storage/uploads/KJ4XwDVW8QspRidUTQIim8rChQgcSkyftRwhbHqc.jpg', 'value_en' => null],
            ['key' => 'home_about_img_2_tag', 'group' => 'home_content', 'label' => 'Tag Foto 2', 'type' => 'text', 'value_id' => 'Restorasi Pesisir', 'value_en' => 'Coastal Restoration'],
            ['key' => 'home_about_img_2_title', 'group' => 'home_content', 'label' => 'Judul Foto 2', 'type' => 'text', 'value_id' => 'Mangrove Climate Action', 'value_en' => 'Mangrove Climate Action'],
            ['key' => 'home_about_img_3', 'group' => 'home_content', 'label' => 'Foto Kolase 3 (Kanan Bawah)', 'type' => 'image', 'value_id' => '/storage/uploads/fcd2cHeQbLOUSrxhzGgKfzxipeo7oRR8W30XxwQc.jpg', 'value_en' => null],
            ['key' => 'home_about_img_3_tag', 'group' => 'home_content', 'label' => 'Tag Foto 3', 'type' => 'text', 'value_id' => 'Riset Konservasi', 'value_en' => 'Conservation Research'],
            ['key' => 'home_about_img_3_title', 'group' => 'home_content', 'label' => 'Judul Foto 3', 'type' => 'text', 'value_id' => 'Pemantauan Lanskap', 'value_en' => 'Landscape Monitoring'],
            ['key' => 'home_about_stat_1_title', 'group' => 'home_content', 'label' => 'Poin Dampak 1 Judul', 'type' => 'text', 'value_id' => '200+ Pemuda Bergerak', 'value_en' => '200+ Active Youth'],
            ['key' => 'home_about_stat_1_desc', 'group' => 'home_content', 'label' => 'Poin Dampak 1 Deskripsi', 'type' => 'text', 'value_id' => 'Berkomitmen terhadap aksi konservasi lapangan melalui riset, advokasi, dan sekolah alam.', 'value_en' => 'Committed to field conservation through research, advocacy, and nature schools.'],
            ['key' => 'home_about_stat_2_title', 'group' => 'home_content', 'label' => 'Poin Dampak 2 Judul', 'type' => 'text', 'value_id' => '9 Proyek Konservasi', 'value_en' => '9 Conservation Projects'],
            ['key' => 'home_about_stat_2_desc', 'group' => 'home_content', 'label' => 'Poin Dampak 2 Deskripsi', 'type' => 'text', 'value_id' => 'Beroperasi secara berkelanjutan dari restorasi mangrove hingga perlindungan satwa liar.', 'value_en' => 'Operating sustainably from mangrove restoration to wildlife protection.'],
            ['key' => 'home_about_stat_3_title', 'group' => 'home_content', 'label' => 'Poin Dampak 3 Judul', 'type' => 'text', 'value_id' => '600+ Pohon Dipulihkan', 'value_en' => '600+ Trees Restored'],
            ['key' => 'home_about_stat_3_desc', 'group' => 'home_content', 'label' => 'Poin Dampak 3 Deskripsi', 'type' => 'text', 'value_id' => 'Aksi restorasi ekosistem pesisir dan kawasan penyangga hutan bersama masyarakat lokal.', 'value_en' => 'Coastal ecosystem and forest buffer zone restoration with local communities.'],

            ['key' => 'home_partners_show', 'group' => 'home_content', 'label' => 'Tampilkan Section Mitra di Beranda', 'type' => 'boolean', 'value_id' => '1', 'value_en' => null],
            ['key' => 'home_partners_badge', 'group' => 'home_content', 'label' => 'Badge Section Mitra', 'type' => 'text', 'value_id' => 'JEJARING KOLABORASI', 'value_en' => 'COLLABORATIVE NETWORK'],
            ['key' => 'home_partners_title', 'group' => 'home_content', 'label' => 'Judul Section Mitra', 'type' => 'text', 'value_id' => 'Komitmen dari Beragam Aktor', 'value_en' => 'Commitment from Diverse Actors'],
            ['key' => 'home_partners_desc', 'group' => 'home_content', 'label' => 'Deskripsi Section Mitra', 'type' => 'textarea', 'value_id' => 'WAnA terdiri dari dan berkolaborasi bersama beragam pemangku kepentingan termasuk lembaga konservasi, inkubator pemuda, lembaga non-pemerintah (NGO), akademisi, dan entitas media. Para anggota ini berkolaborasi untuk mendorong aksi nyata berbasis alam dan praktik-praktik berkelanjutan.', 'value_en' => 'WAnA collaborates with diverse stakeholders including conservation agencies, youth incubators, NGOs, academia, and media entities.'],

            ['key' => 'home_cta_show', 'group' => 'home_content', 'label' => 'Tampilkan Section CTA Beranda', 'type' => 'boolean', 'value_id' => '1', 'value_en' => null],
            ['key' => 'home_cta_title', 'group' => 'home_content', 'label' => 'Judul Banner CTA Beranda', 'type' => 'text', 'value_id' => 'Mari Berkolaborasi', 'value_en' => 'Let\'s Collaborate'],
            ['key' => 'home_cta_desc', 'group' => 'home_content', 'label' => 'Deskripsi Banner CTA Beranda', 'type' => 'textarea', 'value_id' => 'Bergabunglah bersama kami dalam mendorong pergerakan lestari bagi alam. Mari bersama-sama menciptakan solusi inovatif untuk masa depan yang lebih hijau dan sejahtera.', 'value_en' => 'Join us in driving sustainable movements for nature. Together we create innovative solutions for a greener future.'],
            ['key' => 'home_cta_button_text', 'group' => 'home_content', 'label' => 'Teks Tombol CTA Beranda', 'type' => 'text', 'value_id' => 'Bergabung Sekarang', 'value_en' => 'Join Now'],
            ['key' => 'home_cta_button_url', 'group' => 'home_content', 'label' => 'Link Tombol CTA Beranda', 'type' => 'text', 'value_id' => '/kontak', 'value_en' => '/kontak'],
            ['key' => 'home_cta_bg', 'group' => 'home_content', 'label' => 'Background Banner CTA Beranda', 'type' => 'image', 'value_id' => '/images/gambar1.png', 'value_en' => null],

            // === 4. TENTANG PAGE CONTENT ===
            ['key' => 'tentang_quote', 'group' => 'tentang_content', 'label' => 'Kutipan Arah Gerak', 'type' => 'text', 'value_id' => 'Memperkuat keterlibatan orang muda dalam aksi konservasi.', 'value_en' => 'Strengthening youth engagement in conservation action.'],
            ['key' => 'tentang_intro', 'group' => 'tentang_content', 'label' => 'Narasi Pengantar Tentang', 'type' => 'textarea', 'value_id' => 'Warna Asri Untuk Alam (WAnA) percaya bahwa masa depan kelestarian bumi berada di tangan generasi yang berani mengambil tindakan nyata hari ini. Melalui perpaduan riset lapangan, kepemimpinan pemuda, dan kolaborasi akar rumput, kami bergerak untuk memulihkan ekosistem dari hulu hingga hilir.', 'value_en' => 'Warna Asri Untuk Alam (WAnA) believes the future of our planet lies in the hands of a generation bold enough to take real action today.'],
            ['key' => 'tentang_visi_title', 'group' => 'tentang_content', 'label' => 'Judul Visi', 'type' => 'text', 'value_id' => 'Terwujudnya Ekosistem yang Lestari dan Berkeadilan', 'value_en' => 'Realizing a Sustainable and Equitable Ecosystem'],
            ['key' => 'tentang_visi_desc', 'group' => 'tentang_content', 'label' => 'Deskripsi Visi', 'type' => 'textarea', 'value_id' => 'Menjadi garda terdepan gerakan orang muda yang tangguh, inklusif, dan berpengaruh dalam menjaga kedaulatan lingkungan hidup serta mewariskan alam yang lestari bagi generasi masa depan.', 'value_en' => 'Becoming the forefront of a resilient, inclusive, and impactful youth movement safeguarding environmental sovereignty for future generations.'],
            ['key' => 'tentang_misi_1', 'group' => 'tentang_content', 'label' => 'Misi 1', 'type' => 'textarea', 'value_id' => 'Mendorong partisipasi aktif anak muda dalam riset konservasi dan aksi restorasi habitat alam.', 'value_en' => 'Encouraging active youth participation in conservation research and natural habitat restoration.'],
            ['key' => 'tentang_misi_2', 'group' => 'tentang_content', 'label' => 'Misi 2', 'type' => 'textarea', 'value_id' => 'Membangun kemitraan erat dengan masyarakat adat dan komunitas lokal sebagai penjaga garis depan hutan.', 'value_en' => 'Building close partnerships with indigenous peoples and local communities as forest guardians.'],
            ['key' => 'tentang_misi_3', 'group' => 'tentang_content', 'label' => 'Misi 3', 'type' => 'textarea', 'value_id' => 'Menghasilkan narasi edukasi iklim yang kontekstual, menarik, dan menjangkau lintas generasi.', 'value_en' => 'Producing contextual, engaging climate education narratives across generations.'],

            // === 5. KONTAK PAGE CONTENT ===
            ['key' => 'kontak_email', 'group' => 'kontak_content', 'label' => 'Email Resmi', 'type' => 'text', 'value_id' => 'wanaasriofficial@gmail.com', 'value_en' => 'wanaasriofficial@gmail.com'],
            ['key' => 'kontak_location', 'group' => 'kontak_content', 'label' => 'Lokasi Sekretariat', 'type' => 'text', 'value_id' => 'Banda Aceh, Aceh — Indonesia', 'value_en' => 'Banda Aceh, Aceh — Indonesia'],
            ['key' => 'kontak_location_desc', 'group' => 'kontak_content', 'label' => 'Keterangan Wilayah Kerja', 'type' => 'text', 'value_id' => 'Mencakup wilayah kerja di Lanskap Ekosistem Leuser & Pesisir Aceh.', 'value_en' => 'Covering the Leuser Ecosystem Landscape & Coastal Aceh.'],
            ['key' => 'kontak_instagram', 'group' => 'kontak_content', 'label' => 'Username Instagram', 'type' => 'text', 'value_id' => '@wanaasri.id', 'value_en' => '@wanaasri.id'],
            ['key' => 'kontak_instagram_url', 'group' => 'kontak_content', 'label' => 'Link Instagram', 'type' => 'text', 'value_id' => 'https://instagram.com/wanaasri.id', 'value_en' => 'https://instagram.com/wanaasri.id'],
            ['key' => 'kontak_whatsapp', 'group' => 'kontak_content', 'label' => 'Nomor WhatsApp (Format 62...)', 'type' => 'text', 'value_id' => '6281263388499', 'value_en' => '6281263388499'],
        ];

        foreach ($defaults as $item) {
            SiteSetting::firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }

        SiteSetting::clearCache();
    }
}
