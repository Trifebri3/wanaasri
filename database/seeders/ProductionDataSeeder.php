<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductionDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Users (Admin WAnA)
        DB::table('users')->upsert([
            [
                'id' => 1,
                'name' => 'Admin WAnA',
                'email' => 'admin@wana.or.id',
                'email_verified_at' => null,
                'password' => '$2y$12$2cIDronmD67tJCaxn6QECO47hbzfTWuqRp/w1W169mavnNBcF01xu',
                'remember_token' => null,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-12 14:48:29',
            ],
        ], ['id'], ['name', 'email', 'password', 'updated_at']);

        // 2. Activities
        DB::table('activities')->upsert([
            [
                'id' => 1,
                'title_id' => 'Peringatan Hari Konservasi Alam Nasional',
                'title_en' => 'National Nature Conservation Day Commemoration',
                'date' => '2023-08-10',
                'location_id' => 'Hutan Kota Tibang, Banda Aceh',
                'location_en' => 'Tibang Forest Park, Banda Aceh',
                'description_id' => 'Kampanye publik dan edukasi pengenalan satwa dilindungi kepada pelajar SMA se-Banda Aceh. Kegiatan ini diisi dengan teater jalanan dan pembagian bibit pohon gratis kepada pengunjung.',
                'description_en' => 'Public campaign and education of protected species to high school students across Banda Aceh. This event featured street theater and free tree seedling distribution to visitors.',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=800',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
            [
                'id' => 2,
                'title_id' => 'Aksi Bersih Pantai & Tanam Mangrove',
                'title_en' => 'Beach Clean-up & Mangrove Planting Action',
                'date' => '2023-11-25',
                'location_id' => 'Pantai Lhoknga, Aceh Besar',
                'location_en' => 'Lhoknga Beach, Aceh Besar',
                'description_id' => 'Kolaborasi bersama 50 relawan lokal mengumpulkan ratusan kilogram sampah plastik yang mencemari pesisir, dilanjutkan dengan penanaman 200 bibit mangrove sebagai upaya mitigasi abrasi.',
                'description_en' => 'Collaborated with 50 local volunteers to collect hundreds of kilograms of plastic waste polluting the coast, followed by planting 200 mangrove seedlings to mitigate abrasion.',
                'image' => '/storage/uploads/tb3UmQeqq0QDUG1t3F2LyhZhfhcSaLiB2GSVoWGF.jpg',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-08 03:16:02',
            ],
            [
                'id' => 3,
                'title_id' => 'Pelatihan Jurnalisme Warga untuk Lingkungan',
                'title_en' => 'Citizen Journalism for Environment Training',
                'date' => '2024-02-15',
                'location_id' => 'Aula Universitas, Banda Aceh',
                'location_en' => 'University Hall, Banda Aceh',
                'description_id' => 'Membekali perwakilan mahasiswa dengan kemampuan menulis artikel, membuat press release, dan memproduksi konten video dokumenter pendek untuk mengawal isu-isu perusakan hutan.',
                'description_en' => 'Equipping student representatives with skills in article writing, press releases, and short documentary video production to guard forest destruction issues.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=800',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
        ], ['id'], ['title_id', 'title_en', 'date', 'location_id', 'location_en', 'description_id', 'description_en', 'image', 'updated_at']);

        // 3. Collaborators
        DB::table('collaborators')->upsert([
            [
                'id' => 1,
                'name' => 'Indonesian Forest Day',
                'category_id' => 'Kolaborator Komunitas',
                'category_en' => 'Community Partner',
                'description_id' => 'Bergerak bersama di momen Hari Hutan Indonesia untuk menyuarakan pentingnya tajuk hijau bagi masa depan.',
                'description_en' => 'Moving together on Indonesia Forest Day to voice the importance of a green canopy for the future.',
                'logo' => '/storage/uploads/v7MTBsIEWfpsX6f78BEk3I6lfOWV3ZdZhXCVCXhE.jpg',
                'order' => 4,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-17 11:25:15',
            ],
            [
                'id' => 2,
                'name' => 'World Orangutan Day',
                'category_id' => '2022 & 2024',
                'category_en' => '2022 & 2024',
                'description_id' => 'Menyoroti pentingnya harmoni antara manusia dan primata dalam satu ekosistem yang sama.',
                'description_en' => 'Highlighting the importance of harmony between humans and primates in the same ecosystem.',
                'logo' => 'https://via.placeholder.com/300x150.png?text=Orangutan+Day',
                'order' => 5,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-17 11:25:23',
            ],
            [
                'id' => 3,
                'name' => 'Bumoe Fest 2023',
                'category_id' => 'Seni dan Kampanye',
                'category_en' => 'Art and Campaign',
                'description_id' => 'Mengawinkan kreativitas seni dengan urgensi kampanye lingkungan agar pesan pelestarian alam lebih mudah diterima.',
                'description_en' => 'Marrying artistic creativity with the urgency of environmental campaigns to make nature conservation messages more accessible.',
                'logo' => 'https://via.placeholder.com/300x150.png?text=Bumoe+Fest',
                'order' => 7,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-17 14:22:39',
            ],
            [
                'id' => 4,
                'name' => 'PIJAR FOUNDATION',
                'category_id' => 'Project Partner',
                'category_en' => 'Project Partner',
                'description_id' => 'Mendukung pelaksanaan Program Green Expedition di Pulau Nasi, Pulo Aceh, Provinsi Aceh.',
                'description_en' => 'Supported the implementation of the Green Expedition Program on Nasi Island, Pulo Aceh, Aceh Province, Indonesia.',
                'logo' => '/storage/uploads/AT4sXY3zm3V2BECST5l1obkq8raco5vnfkxvO17D.png',
                'order' => 1,
                'created_at' => '2026-07-17 11:12:50',
                'updated_at' => '2026-07-17 11:12:50',
            ],
            [
                'id' => 5,
                'name' => 'Yayasan Forum Konservasi Leuser',
                'category_id' => 'Project Partner',
                'category_en' => 'Project Partner',
                'description_id' => 'Mendukung produksi video animasi kampanye perlindungan satwa liar di Kawasan Ekosistem Leuser dari perburuan dan perdagangan ilegal.',
                'description_en' => 'Supported the production of an animated campaign video to protect wildlife in the Leuser Ecosystem from illegal hunting and wildlife trafficking.',
                'logo' => '/storage/uploads/DpHk1R0FuRqq2w9v0Kc4AmGB6epxQeuk6pzFqP6P.jpg',
                'order' => 2,
                'created_at' => '2026-07-17 11:24:58',
                'updated_at' => '2026-07-17 11:25:09',
            ],
            [
                'id' => 6,
                'name' => 'TEEN GO GREEN INDONESIA',
                'category_id' => 'Project Partner',
                'category_en' => 'Project Partner',
                'description_id' => 'Mendukung Program Mangrove Climate Action',
                'description_en' => 'Supporting the Mangrove Climate Action Program',
                'logo' => '/storage/uploads/hNLgNEdETAUvrPcER8LjCk3O3f9w0R6vIrTJEvg8.png',
                'order' => 3,
                'created_at' => '2026-07-17 14:22:31',
                'updated_at' => '2026-07-17 14:24:06',
            ],
        ], ['id'], ['name', 'category_id', 'category_en', 'description_id', 'description_en', 'logo', 'order', 'updated_at']);

        // 4. Galleries (enriched with slug, photos JSON, event_date, is_featured for v2 schema)
        $galleries = [
            [
                'id' => 1,
                'title_id' => 'Aksi Tanam Mangrove Lamnga',
                'title_en' => 'Lamnga Mangrove Planting Action',
                'category_id' => 'Restorasi',
                'category_en' => 'Restoration',
                'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=1000&auto=format&fit=crop',
                'description_id' => 'Bersama 30 pemuda memulihkan pesisir Banda Aceh.',
                'description_en' => 'Together with 30 youths restoring Banda Aceh coast.',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
            [
                'id' => 2,
                'title_id' => 'Global Tiger Day',
                'title_en' => 'Global Tiger Day',
                'category_id' => 'Kampanye',
                'category_en' => 'Campaign',
                'image' => '/storage/uploads/692EsXqvj1CT1hGIkAijPD5sd0k4l4AtG9jmGZZ2.jpg',
                'description_id' => 'Kampanye pelestarian harimau sumatera.',
                'description_en' => 'Sumatran tiger conservation campaign.',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-08 03:16:19',
            ],
            [
                'id' => 3,
                'title_id' => 'Program Pijar',
                'title_en' => 'Pijar Program',
                'category_id' => 'Edukasi',
                'category_en' => 'Education',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop',
                'description_id' => 'Edukasi konservasi di ruang kelas.',
                'description_en' => 'Conservation education in classrooms.',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
            [
                'id' => 4,
                'title_id' => 'Green Expedition Pulau Nasi',
                'title_en' => 'Green Expedition Pulau Nasi',
                'category_id' => 'Ekspedisi',
                'category_en' => 'Expedition',
                'image' => 'https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=800&auto=format&fit=crop',
                'description_id' => 'Pembersihan pantai dan edukasi sampah.',
                'description_en' => 'Beach clean-up and waste education.',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
        ];

        foreach ($galleries as &$g) {
            $g['slug'] = Str::slug($g['title_id']);
            $g['photos'] = json_encode([$g['image']]);
            $g['location_id'] = 'Aceh';
            $g['location_en'] = 'Aceh';
            $g['event_date'] = '2026-06-07';
            $g['is_featured'] = true;
        }
        DB::table('galleries')->upsert($galleries, ['id'], ['slug', 'title_id', 'title_en', 'category_id', 'category_en', 'image', 'photos', 'location_id', 'location_en', 'event_date', 'is_featured', 'description_id', 'description_en', 'updated_at']);

        // 5. Impacts
        DB::table('impacts')->upsert([
            ['id' => 1, 'value' => '~$7.311', 'label_id' => 'Dana Hibah Dikelola', 'label_en' => 'Grants Managed', 'sublabel_id' => 'Dari pendonor internasional', 'sublabel_en' => 'From international donors', 'icon' => 'money', 'order' => 1, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
            ['id' => 2, 'value' => '9', 'label_id' => 'Proyek Dijalankan', 'label_en' => 'Projects Executed', 'sublabel_id' => 'Berfokus pada pelestarian & edukasi', 'sublabel_en' => 'Focused on conservation & education', 'icon' => 'briefcase', 'order' => 2, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
            ['id' => 3, 'value' => '200+', 'label_id' => 'Pemuda Terlibat', 'label_en' => 'Youth Engaged', 'sublabel_id' => 'Sebagai relawan & peserta aktif', 'sublabel_en' => 'As volunteers & active participants', 'icon' => 'users', 'order' => 3, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
            ['id' => 4, 'value' => '31+', 'label_id' => 'Mitra Kolaborator', 'label_en' => 'Collaborator Partners', 'sublabel_id' => 'Pemerintah, NGO, Seniman & Sekolah', 'sublabel_en' => 'Government, NGOs, Artists & Schools', 'icon' => 'globe', 'order' => 4, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
            ['id' => 5, 'value' => '600+', 'label_id' => 'Pohon Mangrove', 'label_en' => 'Mangrove Trees', 'sublabel_id' => 'Tertanam di 200 m² pesisir', 'sublabel_en' => 'Planted in 200 m² of coast', 'icon' => 'tree', 'order' => 5, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
            ['id' => 6, 'value' => '106K', 'label_id' => 'Penonton Digital', 'label_en' => 'Digital Views', 'sublabel_id' => 'Melalui video kampanye medsos', 'sublabel_en' => 'Through social media videos', 'icon' => 'play', 'order' => 6, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-06-07 19:48:30'],
        ], ['id'], ['value', 'label_id', 'label_en', 'sublabel_id', 'sublabel_en', 'icon', 'order', 'updated_at']);

        // 6. News
        DB::table('news')->upsert([
            [
                'id' => 1,
                'title_id' => 'WAnA Gelar Kampanye Penanaman Mangrove di Pesisir Lamnga',
                'title_en' => 'WAnA Holds Mangrove Planting Campaign on Lamnga Coast',
                'slug' => 'wana-gelar-kampanye-penanaman-mangrove-lamnga',
                'content_id' => 'Gerakan Warna Asri Untuk Alam (WAnA) sukses melaksanakan aksi penanaman 600 bibit mangrove di kawasan pesisir Lamnga, Aceh Besar. Kegiatan ini berkolaborasi dengan komunitas lokal dan didukung penuh oleh Plan International Indonesia serta Australia AID. Aksi ini bertujuan untuk merestorasi ekosistem pesisir yang terancam abrasi dan menjadi habitat baru bagi kepiting serta ikan bakau.',
                'content_en' => 'The Warna Asri Untuk Alam (WAnA) movement successfully planted 600 mangrove seedlings along the coast of Lamnga, Aceh Besar. This activity collaborated with local communities and was fully supported by Plan International Indonesia and Australia AID. The action aims to restore the coastal ecosystem threatened by abrasion and provide new habitats for mangrove crabs and fish.',
                'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=1000&auto=format&fit=crop',
                'published_at' => '2026-06-07 19:48:30',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
            [
                'id' => 2,
                'title_id' => 'Kampanye #StopDeforestasi Rawa Singkil Suarakan Perlindungan Orangutan',
                'title_en' => 'StopDeforestation campaign in Singkil Swamp Voices Orangutan Protection',
                'slug' => 'kampanye-stop-deforestasi-rawa-singkil-orangutan',
                'content_id' => 'Melalui advokasi digital yang terpadu, WAnA bersama para mitra meluncurkan petisi daring untuk menghentikan alih fungsi lahan ilegal di Suaka Margasatwa Rawa Singkil. Kampanye ini mendapatkan perhatian dari puluhan ribu warganet dan mendesak penegak hukum mengambil tindakan tegas terhadap perusak habitat satwa yang terancam punah.',
                'content_en' => 'Through integrated digital advocacy, WAnA and partners launched an online petition to stop illegal land conversion in the Rawa Singkil Wildlife Sanctuary. The campaign gained attention from tens of thousands of netizens and urged law enforcement to take firm action against the destroyers of endangered species habitats.',
                'image' => 'https://images.unsplash.com/photo-1549113645-037130a84594?q=80&w=600&auto=format&fit=crop',
                'published_at' => '2026-06-04 19:48:30',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
            [
                'id' => 3,
                'title_id' => 'Mengedukasi Generasi Muda Tentang Krisis Iklim lewat Green Expedition',
                'title_en' => 'Educating the Younger Generation on the Climate Crisis through Green Expedition',
                'slug' => 'edukasi-generasi-muda-krisis-iklim-green-expedition',
                'content_id' => 'Dalam rangka memperingati Hari Konservasi Alam, tim relawan WAnA mengadakan ekspedisi edukatif ke Pulau Nasi. Sebanyak 30 siswa sekolah dasar dilatih mengenali dampak krisis iklim mikro melalui permainan seru dan kegiatan outbound yang menanamkan kecintaan pada alam sejak usia dini.',
                'content_en' => 'In commemoration of Nature Conservation Day, WAnA volunteer teams conducted an educational expedition to Pulau Nasi. As many as 30 primary school students were trained to recognize the impact of micro-climate crises through exciting games and outbound activities that foster a love for nature from an early age.',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop',
                'published_at' => '2026-05-31 19:48:30',
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-06-07 19:48:30',
            ],
        ], ['id'], ['title_id', 'title_en', 'slug', 'content_id', 'content_en', 'image', 'published_at', 'updated_at']);

        // 7. Programs
        DB::table('programs')->upsert([
            [
                'id' => 1,
                'title_id' => 'Global Tiger Day Campaign',
                'title_en' => 'Global Tiger Day Campaign',
                'description_id' => "Dalam rangka memperingati Hari Harimau Sedunia setiap 29 Juli, Warna Asri Untuk Alam berkolaborasi dengan Forum HarimauKita, Tiger Heart Aceh, dan didukung oleh Yayasan HAkA menyelenggarakan kampanye publik untuk meningkatkan kesadaran masyarakat tentang pentingnya perlindungan Harimau Sumatra sebagai satwa liar yang dilindungi dan menjadi bagian penting dari hutan Aceh.\r\nMengusung tema \"Measuring the Survival Chances of Sumatran Tigers in Aceh's Forests\", kampanye ini melibatkan generasi muda melalui berbagai kegiatan kreatif, seperti teatrikal, parade, live painting, dan talkshow bersama perwakilan pemerintah dan organisasi konservasi. Kegiatan ini menjadi ruang edukasi sekaligus kolaborasi untuk memperkuat dukungan publik terhadap upaya perlindungan Harimau Sumatra dari ancaman perburuan dan perdagangan ilegal.",
                'description_en' => "To commemorate Global Tiger Day, observed annually on 29 July, Warna Asri Untuk Alam (WAnA) collaborated with Forum HarimauKita, Tiger Heart Aceh, with support from Yayasan HAkA, to organize a public awareness campaign highlighting the importance of conserving the Sumatran Tiger—a protected species that inhabits the forests of Aceh.\r\nUnder the theme \"Measuring the Survival Chances of Sumatran Tigers in Aceh's Forests,\" the campaign engaged young people through a series of creative activities, including a theatrical performance, parade, live painting, and a public talk featuring representatives from government institutions and conservation organizations. The event served as a platform to raise awareness about the conservation status of the Sumatran Tiger and to showcase ongoing efforts by local and national organizations to combat poaching and illegal wildlife trade.",
                'impact_value' => '50+ Pemuda',
                'impact_label_id' => 'Kampanye ini melibatkan 50+ pemuda dan 25 mitra dari berbagai sektor, menghasilkan dua karya seni, serta mendistribusikan 200 bibit pohon multiguna kepada masyarakat.',
                'impact_label_en' => 'The campaign engaged 50+ young people and 25 partners from various sectors, produced two artworks, and distributed 200 multi-purpose tree seedlings to local communities.',
                'image' => '/storage/uploads/t6EJ3cZljZKYFEBlg5alaNjFv89HGQJOVqk04GPD.jpg',
                'order' => 7,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-21 08:37:57',
            ],
            [
                'id' => 2,
                'title_id' => 'Program Inovasi Pelajar (Pijar)',
                'title_en' => 'Student Innovation Program (Pijar)',
                'description_id' => "Program Inovasi Pelajar (PIJAR) merupakan ruang kolaborasi bagi generasi muda untuk berdiskusi, berbagi gagasan, dan menciptakan inovasi yang berkontribusi pada isu lingkungan, sosial, dan kepemudaan.\r\nMelalui Focus Group Discussion (FGD) yang menghadirkan tiga narasumber dari berbagai latar belakang, peserta diajak mengeksplorasi tantangan yang dihadapi generasi muda sekaligus merumuskan solusi dan inovasi yang dapat diwujudkan melalui aksi nyata. \r\n\r\nProgram ini melibatkan 30 pemuda dari berbagai wilayah di Aceh untuk menghimpun aspirasi, ide, dan solusi terkait isu lingkungan, sosial, dan kepemudaan. Kegiatan ini memperkuat pemahaman tentang keadilan sosial dan keberlanjutan lingkungan, sekaligus mendorong lahirnya inovasi, aksi kolaboratif, serta keberanian generasi muda dalam menyampaikan gagasan dan meningkatkan kepedulian terhadap kesehatan mental",
                'description_en' => "The Student Innovation Program (PIJAR) is a collaborative platform that empowers young people to exchange ideas, foster innovation, and contribute to environmental, social, and youth-related issues.\r\n\r\nThrough a Focus Group Discussion (FGD) featuring three speakers from diverse backgrounds, participants explored the challenges facing young people while developing practical solutions and innovative ideas that can be translated into meaningful action.\r\n\r\nThe program engaged 30 young people from across Aceh to gather aspirations, ideas, and solutions on environmental, social, and youth issues. It strengthened participants' understanding of social justice and environmental sustainability, while encouraging youth-led innovation, collaborative action, and the confidence to share their ideas. The program also promoted greater awareness of the importance of mental health among young people.",
                'impact_value' => '30+ Young People',
                'impact_label_id' => 'Pemuda berasal dari berbagai daerah di provinsi Aceh.',
                'impact_label_en' => 'Young people from various regions in Aceh Province',
                'image' => '/storage/uploads/OiVWorbtEP5OO4CzBmjBsTbVz0NjNWWx9xeawM1b.jpg',
                'order' => 6,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-21 03:04:56',
            ],
            [
                'id' => 4,
                'title_id' => 'Mangrove Climate Action',
                'title_en' => 'Mangrove Climate Action',
                'description_id' => 'Mangrove Climate Action merupakan inisiatif yang mendorong anak muda untuk terlibat langsung dalam aksi lingkungan menanam mangrove, sekaligus membangun pemahaman dan kapasitas mereka dalam berkontribusi terhadap keberlanjutan ekosistem. Kegiatan ini merupakan implementasi program Pemimpin Muda Untuk Iklim dari Teen Go Green Indonesia, Didukung Plan International & Australia AID.',
                'description_en' => 'Mangrove Climate Action is an initiative that encourages young people to get directly involved in environmental action by planting mangroves, while also building their understanding and capacity to contribute to ecosystem sustainability. This activity is part of the implementation of the Young Leaders for Climate program by Teen Go Green Indonesia, supported by Plan International and Australia Aid.',
                'impact_value' => '40+ Pemuda',
                'impact_label_id' => 'Sebanyak lebih dari 600 bibit mangrove ditanam dan dipantau pertumbuhannya selama tiga bulan, serta peserta memperoleh edukasi konservasi mangrove langsung dari para ahli.',
                'impact_label_en' => 'Over 600 mangrove seedlings were planted and monitored for three months, while participants also received mangrove conservation training from experts.',
                'image' => '/storage/uploads/KJ4XwDVW8QspRidUTQIim8rChQgcSkyftRwhbHqc.jpg',
                'order' => 2,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-17 11:46:22',
            ],
            [
                'id' => 5,
                'title_id' => 'Video Animasi "Dimana Bumi Satwa"',
                'title_en' => 'Short Animation Video "Dimana Bumi Satwa"',
                'description_id' => "Film “Di Mana Bumi Satwa” merupakan film animasi pendek yang mengangkat isu kejahatan terhadap satwa liar, khususnya praktik perburuan dan perdagangan ilegal. Film ini menjadi bentuk kepedulian dan dukungan kami dalam memperjuangkan kelestarian alam serta hak hidup yang layak bagi satwa liar. 📢\r\n\r\nKarya ini merupakan hasil kolaborasi antara Warna Asri Untuk Alam (WAnA), Forum Konservasi Leuser (FKL), Yayasan HAkA, dan para seniman Aceh. Melalui pendekatan kreatif, film ini mengajak masyarakat luas untuk berperan aktif dalam mendukung upaya konservasi demi menjaga keberlangsungan hidup satwa liar, baik di Kawasan Ekosistem Leuser (KEL) maupun di berbagai wilayah Indonesia lainnya.\r\n\r\nFilm “Di Mana Bumi Satwa” telah mendapatkan lebih dari 54.539 tayangan melalui platform YouTube dan Instagram, menunjukkan tingginya minat publik terhadap pesan perlindungan satwa liar.",
                'description_en' => "The film “Di Mana Bumi Satwa” is a short animated film that highlights wildlife crimes, particularly illegal hunting and wildlife trafficking. This film represents our commitment and support in promoting nature conservation and advocating for the right of wildlife to survive in their natural habitats. 📢\r\nThis creative work is a collaboration between Warna Asri Untuk Alam (WAnA), Leuser Conservation Forum (FKL), Yayasan HAkA, and Acehnese artists. Through a creative approach, the film encourages the public to actively support conservation efforts to safeguard the survival of wildlife, both within the Leuser Ecosystem and other regions across Indonesia.\r\nThe film “Di Mana Bumi Satwa” has reached more than 54,539 views across YouTube and Instagram platforms, demonstrating strong public interest and engagement with wildlife protection messages.",
                'impact_value' => '54k+ Views',
                'impact_label_id' => 'Di YouTube & Instagram secara organik, serta 36 peserta launching online.',
                'impact_label_en' => 'Organic views on YouTube & Instagram, and 36 online launch attendees.',
                'image' => '/storage/uploads/KNsVLW1TRULLdhPeB1xp3uWo0ymjRJ9z6p0GI7p5.jpg',
                'order' => 3,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-17 15:58:48',
            ],
            [
                'id' => 6,
                'title_id' => 'Kampanye Digital untuk Melindungi Suaka Margasatwa Rawa Singkil',
                'title_en' => 'Digital Campaign to Protect the Rawa Singkil Wildlife Reserve',
                'description_id' => 'Kampanye ini merupakan kolaborasi antara Warna Asri Untuk Alam (WAnA), Pemuda Pembela Lingkungan Hidup (P2LH), Yayasan HAkA, dan Bumoe Fest untuk memperkuat upaya perlindungan Suaka Margasatwa Rawa Singkil dari ancaman deforestasi akibat pembukaan kebun sawit ilegal. Melalui kampanye digital dan petisi daring di Change.org, inisiatif ini mendorong partisipasi publik serta mengajak pemerintah mengambil tindakan hukum yang tegas terhadap pelaku perambahan dan pembukaan lahan ilegal di kawasan konservasi tersebut.',
                'description_en' => 'This campaign is a collaborative initiative by Warna Asri Untuk Alam (WAnA), Pemuda Pembela Lingkungan Hidup (P2LH), Yayasan HAkA, and Bumoe Fest to strengthen the protection of the Rawa Singkil Wildlife Reserve from deforestation driven by illegal oil palm expansion. Through a digital campaign and an online petition on Change.org, the initiative mobilized public support while urging the government to take firm legal action against those responsible for illegal encroachment and land clearing within this protected area.',
                'impact_value' => '28k+ Views & Likes',
                'impact_label_id' => 'Sebanyak 15 konten kampanye telah dipublikasikan, menjangkau 28.438 views dan likes yang berfokus pada isu deforestasi di Suaka Margasatwa Rawa Singkil.',
                'impact_label_en' => 'A total of 15 campaign contents were published, generating 28,438 views and likes across our digital platforms, highlighting the issue of deforestation in the Rawa Singkil Wildlife Reserve.',
                'image' => '/storage/uploads/WuGrrUJGo08Qr1JjrUMwsnguEZEC8FJf5T1OhGzT.jpg',
                'order' => 4,
                'created_at' => '2026-06-07 19:48:30',
                'updated_at' => '2026-07-21 03:55:00',
            ],
            [
                'id' => 8,
                'title_id' => 'Green Expedition di Pulau Nasi',
                'title_en' => 'Green Expedition in Nasi Island',
                'description_id' => "Green Expedition (GE) merupakan program edukasi yang dirancang sebagai ruang belajar bagi siswa Sekolah Dasar (SD) untuk memperluas pengetahuan, meningkatkan keterampilan, serta menumbuhkan kepedulian dan kecintaan terhadap lingkungan. Sebagai bagian dari proses pembelajaran, WAnA menyusun modul edukasi yang membahas keanekaragaman hayati laut, perubahan iklim, serta dampak sampah plastik terhadap kesehatan ekosistem laut.\r\n\r\nProgram ini juga dilengkapi dengan aksi nyata berupa penanaman pohon di lingkungan sekolah sebagai upaya menanamkan nilai-nilai pelestarian lingkungan sejak usia dini.",
                'description_en' => 'Green Expedition (GE) is an environmental education program designed to provide elementary school students with opportunities to expand their knowledge, develop practical skills, and foster a lifelong appreciation for nature. As part of the program, WAnA developed educational modules covering marine biodiversity, climate change, and the impacts of plastic pollution on ocean health. The program also includes hands-on environmental action through tree-planting activities within school grounds, encouraging students to actively contribute to environmental conservation from an early age.',
                'impact_value' => '30+ Siswa/i',
                'impact_label_id' => 'Program ini melaksanakan 6 kegiatan edukasi interaktif dan menanam 20 bibit pohon sebagai upaya meningkatkan kesadaran lingkungan serta mendorong aksi konservasi di kalangan siswa.',
                'impact_label_en' => 'The program delivered 6 interactive educational activities and planted 20 tree seedlings to promote environmental awareness and conservation among students.',
                'image' => '/storage/uploads/TrgROIdQxMwvWdZLLSX2VVunnblSxyZL52SZ9pRB.jpg',
                'order' => 1,
                'created_at' => '2026-07-14 09:54:14',
                'updated_at' => '2026-07-17 16:29:40',
            ],
            [
                'id' => 9,
                'title_id' => '#BackToSchool: Dukung Anak-anak Terdampak Banjir Aceh Kembali ke Sekolah',
                'title_en' => '#BackToSchool: Helping Flood-Affected Aceh Students Return to School',
                'description_id' => 'Sebagai respons atas banjir yang melanda Aceh pada November 2025, kami berkolaborasi dengan Palm Is Not My ID (PINMID) dan Volunteernesia melalui kampanye #BackToSchool. Kampanye ini diawali dengan penyebaran konten edukatif mengenai keterkaitan hutan, deforestasi, dan bencana banjir, kemudian dilanjutkan dengan penyaluran 81 paket perlengkapan sekolah dan kebutuhan kesehatan kepada siswa SDN 13 Langkahan, Desa Lubok Pusaka, Kabupaten Aceh Utara, untuk mendukung mereka kembali belajar setelah bencana.',
                'description_en' => 'In response to the devastating floods that struck Aceh in November 2025, we partnered with Palm Is Not My ID (PINMID) and Volunteernesia to launch the #BackToSchool campaign. The initiative began with educational content highlighting the links between forests, deforestation, and flood disasters. We then distributed 81 back-to-school kits containing outdoor clothing, school bags, notebooks, coloring supplies, and other essential stationery, along with health supplies such as vitamins, honey, oral rehydration salts, snacks, and face masks. The donations were delivered to SDN 13 Langkahan in Lubok Pusaka Village, North Aceh, Indonesia, to support students as they returned to school after the disaster.',
                'impact_value' => '118 Students',
                'impact_label_id' => 'Penyaluran 81 paket perlengkapan sekolah untuk mendukung siswa kembali belajar.',
                'impact_label_en' => 'Distribution of 81 school supply kits to support students’ return to school.',
                'image' => '/storage/uploads/QVLz2ktUNrRrw2EbHW3INyDBCs72z6xjJFLYAVMY.png',
                'order' => 0,
                'created_at' => '2026-07-23 12:03:06',
                'updated_at' => '2026-07-23 12:03:06',
            ],
        ], ['id'], ['title_id', 'title_en', 'description_id', 'description_en', 'impact_value', 'impact_label_id', 'impact_label_en', 'image', 'order', 'updated_at']);

        // 8. Teams
        DB::table('teams')->upsert([
            ['id' => 1, 'name' => 'Raja Mulkan Azhari', 'role_id' => 'Founder and Strategic Partnership', 'role_en' => 'Founder and Strategic Partnership', 'type' => 'founder_supervisor', 'photo' => '/storage/uploads/hpiu0TNJwONRY7cRjn2LfKfp8lPxVWIgtURo0T5A.jpg', 'linkedin' => 'https://www.linkedin.com/in/rajamulkan/', 'instagram' => 'https://www.instagram.com/rajamulkan/', 'order' => 1, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:35:38'],
            ['id' => 2, 'name' => 'Kemala Handayani', 'role_id' => 'Supervisory Board Member', 'role_en' => 'Supervisory Board Member', 'type' => 'founder_supervisor', 'photo' => '/storage/uploads/G7dZh4Brc8dRLP3n58zqfsuHZEJaU97ct5wX0RGg.jpg', 'linkedin' => '#', 'instagram' => 'https://www.instagram.com/kemalakekem/', 'order' => 2, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:38:09'],
            ['id' => 3, 'name' => 'Khadafi S', 'role_id' => 'Supervisory Board Member', 'role_en' => 'Supervisory Board Member', 'type' => 'founder_supervisor', 'photo' => '/storage/uploads/WwkNOQHdI3g9iqNXQgwO4gPp6Vv1cEc83eMAJCJf.jpg', 'linkedin' => '#', 'instagram' => '#', 'order' => 3, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:38:32'],
            ['id' => 4, 'name' => 'Risma Daulay', 'role_id' => 'Chairperson', 'role_en' => 'Chairperson', 'type' => 'chair_vice_chair', 'photo' => '/storage/uploads/rYDJXWaSlE1VfuO4Y3guuGCGWNMvzilJoWtWmkAL.png', 'linkedin' => 'https://www.linkedin.com/in/risma-daulay/', 'instagram' => 'https://www.instagram.com/rismalwdly/', 'order' => 1, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:35:52'],
            ['id' => 5, 'name' => 'Helmi Pratama', 'role_id' => 'Vice-Chair', 'role_en' => 'Vice-Chair', 'type' => 'chair_vice_chair', 'photo' => 'https://via.placeholder.com/400x500.png?text=Helmi+P', 'linkedin' => '#', 'instagram' => '#', 'order' => 2, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:38:58'],
            ['id' => 6, 'name' => 'Maulidia', 'role_id' => 'Research & Education', 'role_en' => 'Research & Education', 'type' => 'core_team', 'photo' => 'https://via.placeholder.com/150x150.png?text=Maulidia', 'linkedin' => '#', 'instagram' => '#', 'order' => 8, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:54:13'],
            ['id' => 7, 'name' => 'Yusliana', 'role_id' => 'Community Empowerment', 'role_en' => 'Community Empowerment', 'type' => 'core_team', 'photo' => '/storage/uploads/EpKRBwtQkm3RDndWOXpg48PwXVlMaML3bVLQggvt.jpg', 'linkedin' => '#', 'instagram' => '#', 'order' => 8, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:59:16'],
            ['id' => 8, 'name' => 'Noni Abdul Majid', 'role_id' => 'Fundraising and Finance', 'role_en' => 'Fundraising and Finance', 'type' => 'core_team', 'photo' => '/storage/uploads/agRxC9PGadij7bpr11zYHHnr1uxjgnew26stwZsA.jpg', 'linkedin' => null, 'instagram' => null, 'order' => 3, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:39:59'],
            ['id' => 9, 'name' => 'Desti Ariani', 'role_id' => 'Community Empowerment Specialist', 'role_en' => 'Community Empowerment Specialist', 'type' => 'core_team', 'photo' => '/storage/uploads/lGpHVbtzPAVzrOgVWlf3WW2ikSdumvxVFyuVVwxo.jpg', 'linkedin' => 'https://www.linkedin.com/in/destiariani?utm_source=share_via&utm_content=profile&utm_medium=member_android', 'instagram' => '#', 'order' => 2, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:39:44'],
            ['id' => 10, 'name' => 'Munira Rezkina', 'role_id' => 'Climate and Biodiversity Policy', 'role_en' => 'Climate and Biodiversity Policy', 'type' => 'core_team', 'photo' => '/storage/uploads/74BHz7OvbBWMF9JgGqUScJTY7OMGByi3R92XUzbf.jpg', 'linkedin' => 'https://www.linkedin.com/in/munirarezkina/?locale=en', 'instagram' => null, 'order' => 1, 'created_at' => '2026-06-07 19:48:30', 'updated_at' => '2026-07-20 15:36:02'],
            ['id' => 11, 'name' => 'Siti Maulizar', 'role_id' => 'Secretary', 'role_en' => 'Secretary', 'type' => 'chair_vice_chair', 'photo' => '/storage/uploads/PmQNEwJ0imNJ4InGDENBDFmehCFC4AqK3SAxaNFq.jpg', 'linkedin' => null, 'instagram' => 'https://www.instagram.com/sitimaulizar__/', 'order' => 3, 'created_at' => '2026-07-12 16:08:46', 'updated_at' => '2026-07-20 15:40:34'],
            ['id' => 12, 'name' => 'A. Baizalwi', 'role_id' => 'Media and Content Writer', 'role_en' => 'Media and Content Writer', 'type' => 'core_team', 'photo' => '/storage/uploads/Eu1V0EulxLD1SdRBt8MfIrPvfH6wpa8Maxh7Yuci.jpg', 'linkedin' => 'https://www.linkedin.com/in/a-baizalwi/', 'instagram' => null, 'order' => 7, 'created_at' => '2026-07-12 16:29:08', 'updated_at' => '2026-07-20 15:59:04'],
            ['id' => 13, 'name' => 'M. Ichlassul Amal', 'role_id' => 'Grant and Partnership', 'role_en' => 'Grant and Partnership', 'type' => 'core_team', 'photo' => '/storage/uploads/s2T34HPfT4SaIimI2oVabCgCS5y1wi2sCC2vU7LC.jpg', 'linkedin' => 'https://www.linkedin.com/in/ichlassulamal?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app', 'instagram' => null, 'order' => 4, 'created_at' => '2026-07-20 15:34:39', 'updated_at' => '2026-07-20 15:35:00'],
            ['id' => 14, 'name' => 'Cut Ajria Ahsayna', 'role_id' => 'Research and Policy Analyst', 'role_en' => 'Research and Policy Analyst', 'type' => 'core_team', 'photo' => '/storage/uploads/JMlO6xP69vWKExNCj111y7rtykQg2jGZz5Il7m1L.jpg', 'linkedin' => 'https://www.linkedin.com/in/cut-ajria-ahsayna-7998182aa?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app', 'instagram' => null, 'order' => 5, 'created_at' => '2026-07-20 15:52:47', 'updated_at' => '2026-07-20 15:52:58'],
            ['id' => 15, 'name' => 'Sandya Aprillia Haryani', 'role_id' => 'Research and Policy Analyst', 'role_en' => 'Research and Policy Analyst', 'type' => 'core_team', 'photo' => '/storage/uploads/3h7YMHdDUzHhGucfp3HbbnY3u7YDGamyTD5VUqgg.jpg', 'linkedin' => 'https://www.linkedin.com/in/sandya-aprillia-haryani?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app', 'instagram' => null, 'order' => 6, 'created_at' => '2026-07-20 16:01:02', 'updated_at' => '2026-07-20 16:01:02'],
        ], ['id'], ['name', 'role_id', 'role_en', 'type', 'photo', 'linkedin', 'instagram', 'order', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
