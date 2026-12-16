<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = null;
        $adminEmail = config('portal.admin_email');
        $adminPassword = config('portal.admin_password');

        if (filled($adminEmail) && filled($adminPassword)) {
            $admin = User::query()->updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Administrator UNIGA',
                    'password' => $adminPassword,
                    'role' => User::ROLE_ADMIN,
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->seedHeroSlides();
        $this->seedPages();
        $this->seedPosts($admin?->id);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedTestimonials();
        $this->seedSiteLinks();
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'badge' => 'Penerimaan Mahasiswa Baru 2026/2027',
                'title' => 'Membangun Generasi Cendekia dan Berdaya Saing Global',
                'subtitle' => 'Universitas Garut menghadirkan delapan fakultas dan program pascasarjana terakreditasi dengan dukungan riset terapan serta lingkungan kampus yang asri di Tatar Garut.',
                'button_label' => 'Jelajahi Program Studi',
                'button_url' => '/program-studi',
                'image_path' => '/images/hero-kampus.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'badge' => 'Akademik & Prestasi',
                'title' => 'Wisuda Sarjana dan Pascasarjana Angkatan XLII Tahun 2026',
                'subtitle' => 'Sebanyak 840 lulusan terbaik siap berkontribusi di dunia industri, pendidikan, pemerintahan, dan kewirausahaan di tingkat nasional.',
                'button_label' => 'Baca Berita Wisuda',
                'button_url' => '/berita',
                'image_path' => '/images/berita-default.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'badge' => 'Riset & Inovasi',
                'title' => 'Penguatan Riset Terapan dan Hilirisasi Inovasi Kampus',
                'subtitle' => 'Kolaborasi lintas fakultas mendorong lahirnya penelitian unggulan di bidang farmasi bahan alam, ketahanan pangan, dan ekonomi kreatif.',
                'button_label' => 'Lihat Fasilitas Riset',
                'button_url' => '/fasilitas',
                'image_path' => '/images/fasilitas-default.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(['title' => $slide['title']], $slide);
        }
    }

    private function seedPages(): void
    {
        Page::query()->updateOrCreate(
            ['slug' => 'sambutan'],
            [
                'title' => 'Merawat Tradisi Keilmuan, Menggerakkan Inovasi untuk Masyarakat',
                'subtitle' => 'Sambutan Pimpinan',
                'content' => "Assalamu'alaikum warahmatullahi wabarakatuh. Universitas Garut terus berkomitmen menghadirkan pendidikan tinggi yang bermutu, relevan dengan kebutuhan industri dan pembangunan daerah, serta berlandaskan nilai-nilai keislaman dan kearifan lokal.\n\nMelalui penguatan riset kolaboratif, tata kelola digital, dan kemitraan strategis nasional maupun internasional, kami mengundang putra-putri terbaik bangsa untuk bertumbuh bersama di kampus kami.",
                'meta' => [
                    'leader_name' => 'Dr. Irfan Nabhani, S.E., M.T.',
                    'leader_title' => 'Rektor Universitas Garut',
                ],
                'image_path' => '/images/rektor.svg',
                'is_published' => true,
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Visi, Misi, dan Tujuan Universitas Garut',
                'subtitle' => 'Profil Institusi',
                'content' => 'Universitas Garut berdiri sebagai perguruan tinggi unggulan di Priangan Timur yang menyelenggarakan pendidikan tinggi berbasis nilai keislaman, integritas keilmuan, dan pengabdian nyata bagi masyarakat.',
                'meta' => [
                    'vision' => 'Menjadi universitas yang unggul, mandiri, dan berakhlak mulia dalam pengembangan ilmu pengetahuan, teknologi, dan seni yang berdaya saing global pada tahun 2035.',
                    'missions' => [
                        'Menyelenggarakan pendidikan tinggi yang bermutu, adaptif terhadap perkembangan teknologi, dan relevan dengan kebutuhan masyarakat.',
                        'Melaksanakan penelitian inovatif dan publikasi ilmiah bereputasi untuk mendukung pembangunan daerah dan nasional.',
                        'Mengembangkan pengabdian kepada masyarakat berbasis pemberdayaan potensi lokal Tatar Garut.',
                        'Membangun tata kelola perguruan tinggi yang transparan, akuntabel, dan berorientasi layanan prima.',
                    ],
                ],
                'image_path' => '/images/hero-kampus.svg',
                'is_published' => true,
            ]
        );
    }

    private function seedPosts(?int $authorId): void
    {
        $posts = [
            [
                'type' => Post::TYPE_NEWS,
                'title' => 'Wisuda Sarjana dan Pascasarjana Angkatan XLII Meluluskan 840 Wisudawan',
                'slug' => 'wisuda-sarjana-dan-pascasarjana-angkatan-xlii-meluluskan-840-wisudawan',
                'category' => 'Akademik',
                'excerpt' => 'Prosesi sidang senat terbuka berlangsung khidmat di Auditorium Kampus I dengan penghargaan bagi lulusan berprestasi.',
                'content' => "GARUT — Universitas Garut resmi menggelar Sidang Senat Terbuka dalam rangka Wisuda Program Sarjana (S1), Profesi, dan Pascasarjana (S2) Angkatan XLII Tahun Akademik 2026/2027 di Auditorium Kampus I, Jalan Raya Samarang.\n\nRektor Universitas Garut dalam pidatonya menyampaikan bahwa sebanyak 840 wisudawan telah menuntaskan pendidikan tinggi dengan standar kompetensi akademik dan karakter yang kuat. Sebanyak 42 persen di antaranya lulus dengan predikat Pujian (Cum Laude).\n\nLulusan Universitas Garut diharapkan mampu menjadi penggerak solusi di tengah masyarakat, baik sebagai profesional, peneliti, maupun wirausahawan mandiri yang menjaga integritas keilmuan.",
                'image_path' => '/images/berita-default.svg',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(1),
            ],
            [
                'type' => Post::TYPE_NEWS,
                'title' => 'Tim Peneliti Fakultas MIPA dan Pertanian Raih Hibah Nasional Riset Terapan',
                'slug' => 'tim-peneliti-fakultas-mipa-dan-pertanian-raih-hibah-nasional-riset-terapan',
                'category' => 'Riset & Inovasi',
                'excerpt' => 'Pengembangan ekstrak herbal khas Garut menjadi produk fitofarmaka terstandar siap memasuki tahap uji klinis lanjutan.',
                'content' => "GARUT — Kolaborasi dosen dan mahasiswa dari Program Studi Farmasi dan Agroteknologi berhasil memperoleh pendanaan hibah riset terapan nasional untuk pengembangan sediaan fitofarmaka berbasis tanaman obat Priangan.\n\nPenelitian ini menargetkan standardisasi bahan aktif lokal agar dapat diproduksi secara berkelanjutan bersama mitra industri farmasi dalam negeri.",
                'image_path' => '/images/fasilitas-default.svg',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(4),
            ],
            [
                'type' => Post::TYPE_NEWS,
                'title' => 'UNIGA dan Pemerintah Kabupaten Garut Perkuat Program Desa Binaan Digital',
                'slug' => 'uniga-dan-pemkab-garut-perkuat-program-desa-binaan-digital',
                'category' => 'Kemitraan',
                'excerpt' => 'Pendampingan UMKM dan digitalisasi tata kelola administrasi desa di 14 kecamatan.',
                'content' => "GARUT — Melalui Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM), Universitas Garut memperluas cakupan desa binaan di 14 kecamatan untuk percepatan literasi digital dan tata kelola UMKM.\n\nMahasiswa KKN tematik diterjunkan untuk mendampingi pelaku usaha lokal dalam pencatatan keuangan digital dan pemasaran produk unggulan daerah.",
                'image_path' => '/images/hero-kampus.svg',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(8),
            ],
            [
                'type' => Post::TYPE_NEWS,
                'title' => 'Peresmian Layanan Perpustakaan Digital 24 Jam untuk Sivitas Akademika',
                'slug' => 'peresmian-layanan-perpustakaan-digital-24-jam-untuk-sivitas-akademika',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Integrasi katalog e-book dan repositori tugas akhir secara terpusat.',
                'content' => "GARUT — Perpustakaan Terpadu Universitas Garut kini menyediakan akses katalog buku elektronik, jurnal terindeks, serta repositori skripsi dan tesis yang dapat diakses mahasiswa kapan saja.\n\nPembaruan sistem ini terintegrasi langsung dengan akun SIAKAD mahasiswa sehingga proses verifikasi dan peminjaman referensi berjalan lebih cepat.",
                'image_path' => '/images/fasilitas-default.svg',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(12),
            ],
            [
                'type' => Post::TYPE_NEWS,
                'title' => 'Jadwal Orientasi Mahasiswa Baru Gelombang I',
                'slug' => 'jadwal-orientasi-mahasiswa-baru-gelombang-i',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Draf jadwal pelaksanaan pengenalan kehidupan kampus bagi mahasiswa baru.',
                'content' => 'Draf panduan kegiatan pengenalan kehidupan kampus bagi mahasiswa baru sedang dalam tahap finalisasi bersama senat mahasiswa dan pimpinan fakultas.',
                'image_path' => '/images/hero-kampus.svg',
                'status' => Post::STATUS_DRAFT,
                'published_at' => null,
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Jadwal Registrasi Ulang Semester Genap 2026/2027',
                'slug' => 'jadwal-registrasi-ulang-semester-genap-2026-2027',
                'category' => 'Penting',
                'excerpt' => 'Pembayaran UKT dan pengisian KRS dibuka melalui SIAKAD Cloud mulai 4 hingga 22 Januari 2027.',
                'content' => "Diberitahukan kepada seluruh mahasiswa aktif Universitas Garut bahwa masa pembayaran UKT dan pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dilaksanakan pada tanggal 4 sampai dengan 22 Januari 2027 melalui portal SIAKAD Cloud.\n\nMahasiswa diharapkan berkonsultasi dengan dosen wali sebelum melakukan persetujuan KRS.",
                'image_path' => null,
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2),
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Seleksi Beasiswa Prestasi Yayasan Universitas Garut',
                'slug' => 'seleksi-beasiswa-prestasi-yayasan-universitas-garut',
                'category' => 'Beasiswa',
                'excerpt' => 'Terbuka bagi mahasiswa aktif semester 3 dan 5 dengan indeks prestasi kumulatif minimal 3,60.',
                'content' => "Yayasan Universitas Garut membuka pendaftaran Beasiswa Prestasi Akademik dan Non-Akademik bagi mahasiswa aktif jenjang Sarjana semester 3 dan 5 dengan IPK minimal 3,60.\n\nBerkas pendaftaran diserahkan ke Bagian Kemahasiswaan masing-masing fakultas paling lambat akhir bulan ini.",
                'image_path' => null,
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(6),
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Pendaftaran Yudisium Periode Februari 2027',
                'slug' => 'pendaftaran-yudisium-periode-februari-2027',
                'category' => 'Akademik',
                'excerpt' => 'Berkas bebas pustaka dan pengesahan skripsi diserahkan ke bagian akademik fakultas masing-masing.',
                'content' => 'Mahasiswa tingkat akhir yang telah menyelesaikan ujian sidang akhir diwajibkan melengkapi surat keterangan bebas pustaka, lembar pengesahan skripsi/tesis, dan mengunggah karya ilmiah ke repositori sebelum pendaftaran yudisium.',
                'image_path' => null,
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, ['user_id' => $authorId])
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'code' => 'FE-MNJ',
                'name' => 'Manajemen & Akuntansi',
                'slug' => 'fakultas-ekonomi-manajemen-akuntansi',
                'faculty' => 'Fakultas Ekonomi',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'S1 Manajemen, S1 Akuntansi, dan S1 Bisnis Digital dengan penguatan tata kelola keuangan modern.',
                'icon' => 'account_balance',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'FT-INF',
                'name' => 'Teknik Informatika & Elektro',
                'slug' => 'fakultas-teknik-informatika-elektro',
                'faculty' => 'Fakultas Teknik',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'S1 Teknik Elektro, S1 Teknik Sipil, dan S1 Teknik Informatika berbasis rekayasa sistem dan perangkat lunak.',
                'icon' => 'engineering',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'FMIPA-FAR',
                'name' => 'Farmasi & Profesi Apoteker',
                'slug' => 'fakultas-mipa-farmasi-apoteker',
                'faculty' => 'Fakultas MIPA',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'S1 Farmasi, Profesi Apoteker, dan S1 Kimia Terapan dengan laboratorium riset fitofarmaka terstandar.',
                'icon' => 'biotech',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'PASCA-MIAN',
                'name' => 'Magister Ilmu Administrasi & Manajemen',
                'slug' => 'program-pascasarjana-magister',
                'faculty' => 'Program Pascasarjana',
                'degree' => 'S2',
                'accreditation' => 'Unggul',
                'description' => 'Magister Manajemen, Magister Ilmu Administrasi Negara, dan Magister Pendidikan Islam.',
                'icon' => 'school',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'code' => 'FAPERTA-AGR',
                'name' => 'Agroteknologi & Peternakan',
                'slug' => 'fakultas-pertanian-agroteknologi',
                'faculty' => 'Fakultas Pertanian',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Pengembangan pertanian berkelanjutan, agribisnis modern, dan teknologi hasil peternakan dataran tinggi.',
                'icon' => 'eco',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'code' => 'FKOM-IKOM',
                'name' => 'Ilmu Komunikasi',
                'slug' => 'fakultas-ilmu-komunikasi',
                'faculty' => 'Fakultas Komunikasi & Informasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Konsentrasi jurnalisme digital, hubungan masyarakat, dan manajemen media massa kontemporer.',
                'icon' => 'campaign',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(['code' => $program['code']], $program);
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Terpadu',
                'slug' => 'perpustakaan-terpadu',
                'category' => 'Akademik',
                'location' => 'Kampus I Samarang',
                'description' => 'Akses koleksi cetak, ruang baca nyaman, dan repositori jurnal digital 24 jam bagi sivitas akademika.',
                'icon' => 'local_library',
                'image_path' => '/images/fasilitas-default.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Riset Terpadu',
                'slug' => 'laboratorium-riset-terpadu',
                'category' => 'Riset',
                'location' => 'Kampus I & II',
                'description' => 'Laboratorium Farmasi, Teknik, Komputer, dan Agroteknologi berstandar praktikum dan penelitian nasional.',
                'icon' => 'science',
                'image_path' => '/images/fasilitas-default.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Masjid Kampus Al-Fath',
                'slug' => 'masjid-kampus-al-fath',
                'category' => 'Ibadah',
                'location' => 'Kampus I Samarang',
                'description' => 'Pusat pembinaan karakter mahasiswa, kajian keislaman rutin, dan kegiatan sosial keagamaan kampus.',
                'icon' => 'mosque',
                'image_path' => '/images/hero-kampus.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Gelanggang & Auditorium Mahasiswa',
                'slug' => 'gelanggang-auditorium-mahasiswa',
                'category' => 'Kemahasiswaan',
                'location' => 'Kampus I Samarang',
                'description' => 'Auditorium utama untuk sidang senat terbuka, seminar nasional, serta sarana olahraga terpadu.',
                'icon' => 'sports_basketball',
                'image_path' => '/images/hero-kampus.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Rizky Fauzan, S.E.',
                'role_label' => 'Alumni 2024 — Manajemen',
                'quote' => 'Pembelajaran berbasis proyek di Fakultas Ekonomi UNIGA membekali saya untuk merintis usaha ekspor kopi Priangan sejak semester akhir.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Rahmawati',
                'role_label' => 'Mahasiswa Semester 7 — Farmasi',
                'quote' => 'Fasilitas laboratorium farmasi dan bimbingan dosen peneliti sangat membantu kami lolos pendanaan PKM tingkat nasional tahun ini.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Dede Kurniawan, M.A.P.',
                'role_label' => 'Alumni Pascasarjana 2025',
                'quote' => 'Program Magister Ilmu Administrasi Negara memberikan perspektif kebijakan publik yang aplikatif bagi tugas saya di pemerintahan daerah.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::query()->updateOrCreate(['name' => $item['name']], $item);
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD Cloud', 'url' => 'https://siakad.uniga.ac.id', 'group' => SiteLink::GROUP_TOPBAR, 'sort_order' => 1, 'is_active' => true],
            ['label' => 'PMB UNIGA', 'url' => 'https://pmb.uniga.ac.id', 'group' => SiteLink::GROUP_TOPBAR, 'sort_order' => 2, 'is_active' => true],
            ['label' => 'SIAKAD Cloud', 'url' => 'https://siakad.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 1, 'is_active' => true],
            ['label' => 'E-Learning UNIGA', 'url' => 'https://elearning.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 2, 'is_active' => true],
            ['label' => 'Portal PMB', 'url' => 'https://pmb.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 3, 'is_active' => true],
            ['label' => 'Jurnal UNIGA', 'url' => 'https://journal.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 4, 'is_active' => true],
            ['label' => 'Repositori Ilmiah', 'url' => 'https://repository.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 5, 'is_active' => true],
            ['label' => 'SIMPEG SDM', 'url' => 'https://simpeg.uniga.ac.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 6, 'is_active' => true],
            ['label' => 'SINTA Kemdiktisaintek', 'url' => 'https://sinta.kemdikbud.go.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 7, 'is_active' => true],
            ['label' => 'SISTER Dikti', 'url' => 'https://sister.kemdikbud.go.id', 'group' => SiteLink::GROUP_FOOTER, 'sort_order' => 8, 'is_active' => true],
        ];

        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label'], 'group' => $link['group']],
                $link
            );
        }
    }
}
