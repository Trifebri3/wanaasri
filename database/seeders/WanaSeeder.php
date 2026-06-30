<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\News;
use App\Models\Team;
use App\Models\Program;
use App\Models\Impact;
use App\Models\Collaborator;
use App\Models\Activity;
use App\Models\Gallery;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class WanaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@wana.or.id'],
            [
                'name' => 'Admin WAnA',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed News (Berita)
        News::truncate();
        News::create([
            'title_id' => 'WAnA Gelar Kampanye Penanaman Mangrove di Pesisir Lamnga',
            'title_en' => 'WAnA Holds Mangrove Planting Campaign on Lamnga Coast',
            'slug' => 'wana-gelar-kampanye-penanaman-mangrove-lamnga',
            'content_id' => 'Gerakan Warna Asri Untuk Alam (WAnA) sukses melaksanakan aksi penanaman 600 bibit mangrove di kawasan pesisir Lamnga, Aceh Besar. Kegiatan ini berkolaborasi dengan komunitas lokal dan didukung penuh oleh Plan International Indonesia serta Australia AID. Aksi ini bertujuan untuk merestorasi ekosistem pesisir yang terancam abrasi dan menjadi habitat baru bagi kepiting serta ikan bakau.',
            'content_en' => 'The Warna Asri Untuk Alam (WAnA) movement successfully planted 600 mangrove seedlings along the coast of Lamnga, Aceh Besar. This activity collaborated with local communities and was fully supported by Plan International Indonesia and Australia AID. The action aims to restore the coastal ecosystem threatened by abrasion and provide new habitats for mangrove crabs and fish.',
            'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=1000&auto=format&fit=crop',
            'published_at' => Carbon::now(),
        ]);
        News::create([
            'title_id' => 'Kampanye #StopDeforestasi Rawa Singkil Suarakan Perlindungan Orangutan',
            'title_en' => 'StopDeforestation campaign in Singkil Swamp Voices Orangutan Protection',
            'slug' => 'kampanye-stop-deforestasi-rawa-singkil-orangutan',
            'content_id' => 'Melalui advokasi digital yang terpadu, WAnA bersama para mitra meluncurkan petisi daring untuk menghentikan alih fungsi lahan ilegal di Suaka Margasatwa Rawa Singkil. Kampanye ini mendapatkan perhatian dari puluhan ribu warganet dan mendesak penegak hukum mengambil tindakan tegas terhadap perusak habitat satwa yang terancam punah.',
            'content_en' => 'Through integrated digital advocacy, WAnA and partners launched an online petition to stop illegal land conversion in the Rawa Singkil Wildlife Sanctuary. The campaign gained attention from tens of thousands of netizens and urged law enforcement to take firm action against the destroyers of endangered species habitats.',
            'image' => 'https://images.unsplash.com/photo-1549113645-037130a84594?q=80&w=600&auto=format&fit=crop',
            'published_at' => Carbon::now()->subDays(3),
        ]);
        News::create([
            'title_id' => 'Mengedukasi Generasi Muda Tentang Krisis Iklim lewat Green Expedition',
            'title_en' => 'Educating the Younger Generation on the Climate Crisis through Green Expedition',
            'slug' => 'edukasi-generasi-muda-krisis-iklim-green-expedition',
            'content_id' => 'Dalam rangka memperingati Hari Konservasi Alam, tim relawan WAnA mengadakan ekspedisi edukatif ke Pulau Nasi. Sebanyak 30 siswa sekolah dasar dilatih mengenali dampak krisis iklim mikro melalui permainan seru dan kegiatan outbound yang menanamkan kecintaan pada alam sejak usia dini.',
            'content_en' => 'In commemoration of Nature Conservation Day, WAnA volunteer teams conducted an educational expedition to Pulau Nasi. As many as 30 primary school students were trained to recognize the impact of micro-climate crises through exciting games and outbound activities that foster a love for nature from an early age.',
            'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop',
            'published_at' => Carbon::now()->subDays(7),
        ]);

        // 3. Seed Team
        Team::truncate();
        $teams = [
            [
                'name' => 'Raja Mulkan',
                'role_id' => 'Pendiri & Pengawas',
                'role_en' => 'Founder & Supervisor',
                'type' => 'founder_supervisor',
                'photo' => 'https://via.placeholder.com/300x300.png?text=Raja+Mulkan',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 1
            ],
            [
                'name' => 'Kemala A',
                'role_id' => 'Pengawas',
                'role_en' => 'Supervisor',
                'type' => 'founder_supervisor',
                'photo' => 'https://via.placeholder.com/300x300.png?text=Kemala+A',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 2
            ],
            [
                'name' => 'Khadafi S',
                'role_id' => 'Pengawas',
                'role_en' => 'Supervisor',
                'type' => 'founder_supervisor',
                'photo' => 'https://via.placeholder.com/300x300.png?text=Khadafi+S',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 3
            ],
            [
                'name' => 'Risma Dly S Maulizar',
                'role_id' => 'Ketua',
                'role_en' => 'Chair',
                'type' => 'chair_vice_chair',
                'photo' => 'https://via.placeholder.com/400x500.png?text=Risma+Dly',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 4
            ],
            [
                'name' => 'Helmi P Baizalwi A',
                'role_id' => 'Wakil Ketua',
                'role_en' => 'Vice-Chair',
                'type' => 'chair_vice_chair',
                'photo' => 'https://via.placeholder.com/400x500.png?text=Helmi+P',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 5
            ],
            [
                'name' => 'Maulidia',
                'role_id' => 'Koordinator Riset & Edukasi',
                'role_en' => 'Research & Education Coordinator',
                'type' => 'core_team',
                'photo' => 'https://via.placeholder.com/150x150.png?text=Maulidia',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 6
            ],
            [
                'name' => 'Yusliana',
                'role_id' => 'Koordinator Pemberdayaan',
                'role_en' => 'Empowerment Coordinator',
                'type' => 'core_team',
                'photo' => 'https://via.placeholder.com/150x150.png?text=Yusliana',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 7
            ],
            [
                'name' => 'Noni AM',
                'role_id' => 'Bendahara',
                'role_en' => 'Treasurer',
                'type' => 'core_team',
                'photo' => 'https://via.placeholder.com/150x150.png?text=Noni',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 8
            ],
            [
                'name' => 'Desti A',
                'role_id' => 'Tim Pemberdayaan',
                'role_en' => 'Empowerment Team',
                'type' => 'core_team',
                'photo' => 'https://via.placeholder.com/150x150.png?text=Desti',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 9
            ],
            [
                'name' => 'Munira K',
                'role_id' => 'Tim Hukum',
                'role_en' => 'Legal Team',
                'type' => 'core_team',
                'photo' => 'https://via.placeholder.com/150x150.png?text=Munira',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 10
            ]
        ];
        foreach ($teams as $t) {
            Team::create($t);
        }

        // 4. Seed Programs
        Program::truncate();
        $programs = [
            [
                'title_id' => 'Global Tiger Day 2022',
                'title_en' => 'Global Tiger Day 2022',
                'description_id' => 'Berkolaborasi bersama Forum HarimauKita & Tiger Heart Aceh. Kami menyelenggarakan teatrikal, live painting, parade, hingga talkshow edukatif.',
                'description_en' => 'Collaborated with Forum HarimauKita & Tiger Heart Aceh. We organized theatrical performances, live painting, parades, and educational talk shows.',
                'impact_value' => '50+ Pemuda',
                'impact_label_id' => 'Panitia terlibat, 25 kolaborator, 200 bibit dibagikan.',
                'impact_label_en' => 'Youth volunteers, 25 collaborators, 200 seedlings distributed.',
                'image' => 'https://images.unsplash.com/photo-1549113645-037130a84594?q=80&w=600&auto=format&fit=crop',
                'order' => 1
            ],
            [
                'title_id' => 'Program Inovasi Pelajar (Pijar)',
                'title_en' => 'Student Innovation Program (Pijar)',
                'description_id' => 'FGD interaktif yang menggabungkan pembahasan tentang isu lingkungan alam dan pentingnya menjaga kesehatan mental.',
                'description_en' => 'Interactive Focus Group Discussions (FGD) combining discussions on environmental issues and the importance of mental health.',
                'impact_value' => '30+ Pemuda',
                'impact_label_id' => 'Hadir aktif, membagikan buku "Aku Berani Bercerita" sebagai pemantik.',
                'impact_label_en' => 'Active attendees, distributed "Aku Berani Bercerita" books.',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop',
                'order' => 2
            ],
            [
                'title_id' => 'Green Expedition di Pulau Nasi',
                'title_en' => 'Green Expedition in Pulau Nasi',
                'description_id' => 'Belajar tentang krisis sampah, pelestarian hutan, dan perubahan iklim yang dikemas secara seru melalui metode bermain dan outbound.',
                'description_en' => 'Learning about waste crises, forest preservation, and climate change in a fun way through interactive games and outbound methods.',
                'impact_value' => '30+ Siswa',
                'impact_label_id' => 'MIN 47 berpartisipasi, 20+ pohon ditanam, 5+ modul selesai.',
                'impact_label_en' => 'MIN 47 participated, 20+ trees planted, 5+ modules completed.',
                'image' => 'https://images.unsplash.com/photo-1596395819057-cb37832860ea?q=80&w=600&auto=format&fit=crop',
                'order' => 3
            ],
            [
                'title_id' => '600+ Mangrove di Lamnga',
                'title_en' => '600+ Mangroves in Lamnga',
                'description_id' => 'Aksi nyata untuk melindungi dan merestorasi area pesisir Banda Aceh yang mengalami kerusakan ekosistem.',
                'description_en' => 'Real actions to protect and restore the coastal areas of Banda Aceh experiencing ecosystem damage.',
                'impact_value' => '600+ Pohon',
                'impact_label_id' => 'Mangrove ditanam, dipantau 3 bulan. Didukung Plan International & Australia AID.',
                'impact_label_en' => 'Mangroves planted, monitored for 3 months. Supported by Plan International & Australia AID.',
                'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=600&auto=format&fit=crop',
                'order' => 4
            ],
            [
                'title_id' => 'Animasi Pendek Leuser Wildlife',
                'title_en' => 'Leuser Wildlife Short Animation',
                'description_id' => 'Kampanye kreatif melawan kejahatan perburuan liar melalui karya animasi yang menceritakan bahaya Illegal Wildlife Trade (IWT).',
                'description_en' => 'Creative campaign against poaching through animated video telling the threat of Illegal Wildlife Trade (IWT).',
                'impact_value' => '54k+ Views',
                'impact_label_id' => 'Di YouTube & Instagram secara organik, serta 36 peserta launching online.',
                'impact_label_en' => 'Organic views on YouTube & Instagram, and 36 online launch attendees.',
                'image' => 'https://images.unsplash.com/photo-1518134346374-184f9d21cb2c?q=80&w=600&auto=format&fit=crop',
                'order' => 5
            ],
            [
                'title_id' => 'Kampanye #StopDeforestasi Rawa Singkil',
                'title_en' => '#StopDeforestation Singkil Swamp Campaign',
                'description_id' => 'Gerakan advokasi digital yang dipadukan dengan petisi di Change.org dan distribusi 15 konten kampanye kritis secara terpadu.',
                'description_en' => 'Digital advocacy movement paired with an online petition on Change.org and distribution of 15 critical campaign contents.',
                'impact_value' => '28k+ Likes',
                'impact_label_id' => 'Dan views di media sosial. Berhasil mendorong penegakan hukum bagi sawit ilegal.',
                'impact_label_en' => 'And views on social media. Pushed legal actions against illegal oil palm.',
                'image' => 'https://images.unsplash.com/photo-1611270418597-a6c77f4b7271?q=80&w=600&auto=format&fit=crop',
                'order' => 6
            ]
        ];
        foreach ($programs as $p) {
            Program::create($p);
        }

        // 5. Seed Impacts
        Impact::truncate();
        $impacts = [
            [
                'value' => '~$7.311',
                'label_id' => 'Dana Hibah Dikelola',
                'label_en' => 'Grants Managed',
                'sublabel_id' => 'Dari pendonor internasional',
                'sublabel_en' => 'From international donors',
                'icon' => 'money',
                'order' => 1
            ],
            [
                'value' => '6',
                'label_id' => 'Proyek Dijalankan',
                'label_en' => 'Projects Executed',
                'sublabel_id' => 'Berfokus pada pelestarian & edukasi',
                'sublabel_en' => 'Focused on conservation & education',
                'icon' => 'briefcase',
                'order' => 2
            ],
            [
                'value' => '200+',
                'label_id' => 'Pemuda Terlibat',
                'label_en' => 'Youth Engaged',
                'sublabel_id' => 'Sebagai relawan & peserta aktif',
                'sublabel_en' => 'As volunteers & active participants',
                'icon' => 'users',
                'order' => 3
            ],
            [
                'value' => '31+',
                'label_id' => 'Mitra Kolaborator',
                'label_en' => 'Collaborator Partners',
                'sublabel_id' => 'Pemerintah, NGO, Seniman & Sekolah',
                'sublabel_en' => 'Government, NGOs, Artists & Schools',
                'icon' => 'globe',
                'order' => 4
            ],
            [
                'value' => '600+',
                'label_id' => 'Pohon Mangrove',
                'label_en' => 'Mangrove Trees',
                'sublabel_id' => 'Tertanam di 200 m² pesisir',
                'sublabel_en' => 'Planted in 200 m² of coast',
                'icon' => 'tree',
                'order' => 5
            ],
            [
                'value' => '106K',
                'label_id' => 'Penonton Digital',
                'label_en' => 'Digital Views',
                'sublabel_id' => 'Melalui video kampanye medsos',
                'sublabel_en' => 'Through social media videos',
                'icon' => 'play',
                'order' => 6
            ]
        ];
        foreach ($impacts as $i) {
            Impact::create($i);
        }

        // 6. Seed Collaborators
        Collaborator::truncate();
        $collaborators = [
            [
                'name' => 'Indonesian Forest Day',
                'category_id' => 'Kolaborator Komunitas',
                'category_en' => 'Community Partner',
                'description_id' => 'Bergerak bersama di momen Hari Hutan Indonesia untuk menyuarakan pentingnya tajuk hijau bagi masa depan.',
                'description_en' => 'Moving together on Indonesia Forest Day to voice the importance of a green canopy for the future.',
                'logo' => 'https://via.placeholder.com/300x150.png?text=Forest+Day',
                'order' => 1
            ],
            [
                'name' => 'World Orangutan Day',
                'category_id' => '2022 & 2024',
                'category_en' => '2022 & 2024',
                'description_id' => 'Menyoroti pentingnya harmoni antara manusia dan primata dalam satu ekosistem yang sama.',
                'description_en' => 'Highlighting the importance of harmony between humans and primates in the same ecosystem.',
                'logo' => 'https://via.placeholder.com/300x150.png?text=Orangutan+Day',
                'order' => 2
            ],
            [
                'name' => 'Bumoe Fest 2023',
                'category_id' => 'Seni dan Kampanye',
                'category_en' => 'Art and Campaign',
                'description_id' => 'Mengawinkan kreativitas seni dengan urgensi kampanye lingkungan agar pesan pelestarian alam lebih mudah diterima.',
                'description_en' => 'Marrying artistic creativity with the urgency of environmental campaigns to make nature conservation messages more accessible.',
                'logo' => 'https://via.placeholder.com/300x150.png?text=Bumoe+Fest',
                'order' => 3
            ]
        ];
        foreach ($collaborators as $c) {
            Collaborator::create($c);
        }

        // 7. Seed Activities
        Activity::truncate();
        Activity::create([
            'title_id' => 'Peringatan Hari Konservasi Alam Nasional',
            'title_en' => 'National Nature Conservation Day Commemoration',
            'date' => '2023-08-10',
            'location_id' => 'Hutan Kota Tibang, Banda Aceh',
            'location_en' => 'Tibang Forest Park, Banda Aceh',
            'description_id' => 'Kampanye publik dan edukasi pengenalan satwa dilindungi kepada pelajar SMA se-Banda Aceh. Kegiatan ini diisi dengan teater jalanan dan pembagian bibit pohon gratis kepada pengunjung.',
            'description_en' => 'Public campaign and education of protected species to high school students across Banda Aceh. This event featured street theater and free tree seedling distribution to visitors.',
            'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=800'
        ]);
        Activity::create([
            'title_id' => 'Aksi Bersih Pantai & Tanam Mangrove',
            'title_en' => 'Beach Clean-up & Mangrove Planting Action',
            'date' => '2023-11-25',
            'location_id' => 'Pantai Lhoknga, Aceh Besar',
            'location_en' => 'Lhoknga Beach, Aceh Besar',
            'description_id' => 'Kolaborasi bersama 50 relawan lokal mengumpulkan ratusan kilogram sampah plastik yang mencemari pesisir, dilanjutkan dengan penanaman 200 bibit mangrove sebagai upaya mitigasi abrasi.',
            'description_en' => 'Collaborated with 50 local volunteers to collect hundreds of kilograms of plastic waste polluting the coast, followed by planting 200 mangrove seedlings to mitigate abrasion.',
            'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=800'
        ]);
        Activity::create([
            'title_id' => 'Pelatihan Jurnalisme Warga untuk Lingkungan',
            'title_en' => 'Citizen Journalism for Environment Training',
            'date' => '2024-02-15',
            'location_id' => 'Aula Universitas, Banda Aceh',
            'location_en' => 'University Hall, Banda Aceh',
            'description_id' => 'Membekali perwakilan mahasiswa dengan kemampuan menulis artikel, membuat press release, dan memproduksi konten video dokumenter pendek untuk mengawal isu-isu perusakan hutan.',
            'description_en' => 'Equipping student representatives with skills in article writing, press releases, and short documentary video production to guard forest destruction issues.',
            'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=800'
        ]);

        // 8. Seed Galleries
        Gallery::truncate();
        Gallery::create([
            'title_id' => 'Aksi Tanam Mangrove Lamnga',
            'title_en' => 'Lamnga Mangrove Planting Action',
            'category_id' => 'Restorasi',
            'category_en' => 'Restoration',
            'image' => 'https://images.unsplash.com/photo-1620956961139-4d64da1ea900?q=80&w=1000&auto=format&fit=crop',
            'description_id' => 'Bersama 30 pemuda memulihkan pesisir Banda Aceh.',
            'description_en' => 'Together with 30 youths restoring Banda Aceh coast.'
        ]);
        Gallery::create([
            'title_id' => 'Global Tiger Day',
            'title_en' => 'Global Tiger Day',
            'category_id' => 'Kampanye',
            'category_en' => 'Campaign',
            'image' => 'https://images.unsplash.com/photo-1549113645-037130a84594?q=80&w=600&auto=format&fit=crop',
            'description_id' => 'Kampanye pelestarian harimau sumatera.',
            'description_en' => 'Sumatran tiger conservation campaign.'
        ]);
        Gallery::create([
            'title_id' => 'Program Pijar',
            'title_en' => 'Pijar Program',
            'category_id' => 'Edukasi',
            'category_en' => 'Education',
            'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop',
            'description_id' => 'Edukasi konservasi di ruang kelas.',
            'description_en' => 'Conservation education in classrooms.'
        ]);
        Gallery::create([
            'title_id' => 'Green Expedition Pulau Nasi',
            'title_en' => 'Green Expedition Pulau Nasi',
            'category_id' => 'Ekspedisi',
            'category_en' => 'Expedition',
            'image' => 'https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=800&auto=format&fit=crop',
            'description_id' => 'Pembersihan pantai dan edukasi sampah.',
            'description_en' => 'Beach clean-up and waste education.'
        ]);
    }
}
