# Modul Praktikum: Website Profil Institusi Sekolah dengan Laravel, MySQL, dan Vibe Coding (OpenCode + 9Router)

Mata Kuliah: Desain Web

## 1. Tujuan Praktikum

Setelah praktikum ini, mahasiswa mampu:

1. Menyiapkan 9Router sebagai gerbang (router) model AI untuk coding agent.

2. Memilih model agent yang sesuai dan menghubungkannya ke OpenCode.

3. Menginstal dan menjalankan OpenCode di dalam proyek Laravel.

4. Menyusun prompt bertahap (vibe coding) untuk membuat landing page profil institusi modern.

5. Membuat modul admin dengan RBAC (Role-Based Access Control) dan CRUD untuk mengelola seluruh konten landing page.

6. Memverifikasi dan memperbaiki hasil kerja agent secara kritis, bukan menerima mentah-mentah.

## 2. Prasyarat dan Alat

| Alat                                 | Keterangan                                                                               |
| ------------------------------------ | ---------------------------------------------------------------------------------------- |
| PHP 8.3 atau lebih baru, Composer    | Untuk Laravel                                                                            |
| MySQL / MariaDB (XAMPP atau Laragon) | Database proyek                                                                          |
| Node.js 20+ dan npm                  | Untuk 9Router, OpenCode, dan Vite/Tailwind                                               |
| Git                                  | Untuk checkpoint hasil kerja agent                                                       |
| Terminal                             | PowerShell, CMD, atau Git Bash (Windows); Terminal (Linux/macOS)                         |
| Browser                              | Untuk dashboard 9Router dan menguji website                                              |
| Proyek Laravel                       | Proyek Laravel yang sudah punya login dan landing page lama (hasil praktikum sebelumnya) |

Cek versi dengan perintah berikut:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

Prinsip vibe coding yang dipakai di modul ini: mahasiswa berperan sebagai product owner dan reviewer. Agent menulis kode, mahasiswa menulis spesifikasi yang jelas, menjalankan hasilnya, membaca diff, dan menentukan apakah hasilnya diterima.

## 3. Praktikum 1: Menyiapkan 9Router

### 3.1 Apa itu 9Router dan perlu akun atau tidak?

9Router adalah aplikasi router AI yang berjalan di komputer Anda sendiri (lokal). Alat coding seperti OpenCode, Cursor, atau Claude Code cukup diarahkan ke satu alamat lokal, lalu 9Router yang meneruskan permintaan ke berbagai provider model AI, lengkap dengan fallback otomatis jika kuota satu provider habis.

Catatan penting tentang "membuat akun": 9Router sendiri dijalankan secara lokal dan menurut dokumentasi resminya tidak mewajibkan pendaftaran untuk menghubungkan provider gratis. Yang perlu "akun" adalah provider model yang Anda hubungkan di dalamnya (misalnya akun Kiro AI untuk login OAuth). Jadi langkah "membuat akun" pada praktikum ini adalah: (a) membuat akun provider yang dipilih bila belum punya, dan (b) membuat API key lokal di dashboard 9Router.

> Daftar provider gratis dan kuotanya berubah dari waktu ke waktu. Beberapa tier gratis provider lama sudah dihentikan, dan daftar model gratis OpenCode berfluktuasi. Dosen/instruktur wajib mengecek halaman Providers di dashboard sebelum praktikum dimulai.

### 3.2 Instalasi dan menjalankan

```bash
npm install -g 9router
9router
```

![Screenshot ilustrasi](website_profil_assets/image1.png)

![Screenshot ilustrasi](website_profil_assets/image2.png)

Jika berhasil, dashboard tersedia di:

- Dashboard: http://localhost:20128/dashboard

- Endpoint API (kompatibel OpenAI): http://localhost:20128/v1

![Screenshot ilustrasi](website_profil_assets/image3.png)

Password 123456

Biarkan terminal ini tetap terbuka selama praktikum. Buka terminal baru untuk pekerjaan berikutnya.

![Screenshot ilustrasi](website_profil_assets/image4.png)

### 3.3 Menghubungkan provider

1. Buka http://localhost:20128/dashboard di browser.

2. Masuk ke menu Providers.

![Screenshot ilustrasi](website_profil_assets/image5.png)

3. Pilih salah satu jalur berikut:

  - OpenCode Free: tanpa autentikasi, daftar model diambil otomatis. Paling cepat untuk praktikum, tetapi model yang tersedia bisa berubah.

  - Kiro AI: login lewat akun (OAuth), mendapat kuota gratis bulanan. Buat akun Kiro terlebih dulu bila belum punya, lalu klik Connect dan ikuti proses login di browser.

  - Provider berbayar/API key sendiri (opsional): masukkan API key provider pilihan Anda.

4. Setelah terhubung, status provider harus tampil aktif.

![Screenshot ilustrasi](website_profil_assets/image6.png)

### 3.4 Membuat API key lokal

1. Di dashboard, buka menu Endpoint (atau bagian API Keys).

2. Buat atau salin API key yang tersedia.

![Screenshot ilustrasi](website_profil_assets/image7.png)

3. Simpan di tempat aman. Jangan memasukkan key ke repositori Git atau membagikannya di grup kelas.

### 3.5 Memilih model agent

Model menentukan kualitas kode yang dihasilkan. Pertimbangkan hal berikut:

| Kriteria           | Pertimbangan                                                                                                |
| ------------------ | ----------------------------------------------------------------------------------------------------------- |
| Kemampuan coding   | Pilih model berkelas coding/agentic. Model kecil cenderung salah di tugas multi-file seperti Laravel + RBAC |
| Konteks            | Tugas ini menyentuh banyak file, pilih model dengan jendela konteks besar                                   |
| Ketersediaan/kuota | Model gratis bisa kena rate limit saat satu kelas memakai bersamaan                                         |
| Format nama model  | Di 9Router modelnya berbentuk prefix/nama-model, contoh dari dokumentasi: kr/claude-sonnet-4.5              |

Cara memilih yang disarankan:

1. Lihat daftar model yang tersedia di dashboard (menu Providers atau Models).

2. Pilih satu model utama berkelas coding yang kuotanya cukup.

3. Bila fitur Combo/fallback tersedia, buat urutan: model utama, lalu model cadangan, agar sesi tidak berhenti saat kuota habis.

4. Catat ID model persis seperti tertulis di dashboard (huruf besar-kecil dan tanda hubung penting).

Uji cepat endpoint (ganti API_KEY dan ID_MODEL):

```bash
curl http://localhost:20128/v1/chat/completions \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer API_KEY" \
  -d '{"model":"ID_MODEL","messages":[{"role":"user","content":"Balas satu kata: siap"}]}'
```

Jika balasan JSON muncul berisi jawaban, 9Router siap dipakai. Pada Windows PowerShell, lebih mudah menguji langsung dari OpenCode (Praktikum 2).

Pertanyaan refleksi: Mengapa kita memakai router lokal dibanding menyetel API key tiap provider langsung di alat coding?

Jalankan lagi terminal dan ketikkan 9router

![Screenshot ilustrasi](website_profil_assets/image8.png)

Pilih hide to tray

![Screenshot ilustrasi](website_profil_assets/image9.png)

## 4. Praktikum 2: Menginstal dan Menjalankan OpenCode

### 4.1 Instalasi

Pilih salah satu cara:

```bash
# Cara 1: npm (semua OS, termasuk Windows)
npm install -g opencode-ai
```

```bash

# Cara 2: skrip instalasi (macOS, Linux, Windows via MSYS/Git Bash)
curl -fsSL https://opencode.ai/install | bash
```

![Screenshot ilustrasi](website_profil_assets/image10.png)

Verifikasi:

```bash
opencode –version
```

```text
buat project laravel baru
```

![Screenshot ilustrasi](website_profil_assets/image11.png)

![Screenshot ilustrasi](website_profil_assets/image12.png)

### 4.2 Menghubungkan OpenCode ke 9Router

OpenCode mendukung provider kustom yang kompatibel OpenAI. Kita arahkan ke endpoint 9Router.

Buat berkas konfigurasi di root proyek bernama opencode.json (konfigurasi per proyek lebih mudah dikelola mahasiswa daripada konfigurasi global):

```json
{
  "$schema": "https://opencode.ai/config.json",
  "provider": {
    "9router": {
      "npm": "@ai-sdk/openai-compatible",
      "name": "9Router (lokal)",
      "options": {
        "baseURL": "http://localhost:20128/v1"
      },
      "models": {
        "ID_MODEL": {
          "name": "Model Praktikum"
        }
      }
    }
  },
  "model": "9router/ID_MODEL"
}
```

Ganti ID_MODEL dengan ID model persis dari dashboard 9Router (contoh: kr/claude-sonnet-4.5).

Simpan API key lewat OpenCode (bukan di berkas proyek):

1. Jalankan opencode di terminal.

![Screenshot ilustrasi](website_profil_assets/image13.png)

![Screenshot ilustrasi](website_profil_assets/image14.png)

2. Ketik /connect, pilih provider kustom/9router, lalu tempel API key dari dashboard 9Router. Key tersimpan di berkas autentikasi lokal OpenCode di komputer Anda.

3. Ketik /models dan pilih model 9router/ID_MODEL.

> Jika menu /connect tidak menampilkan provider kustom pada versi OpenCode Anda, alternatifnya buat berkas auth.json lokal OpenCode atau gunakan variabel lingkungan sesuai dokumentasi terbaru di opencode.ai. Instruktur sebaiknya menguji alur ini di versi OpenCode yang dipakai kelas.

Tambahkan ke .gitignore bila opencode.json Anda memuat informasi sensitif (sebaiknya tidak ada key di dalamnya).

### 4.3 Menjalankan OpenCode di proyek Laravel

```bash
cd path/ke/proyek-laravel-anda
git init            # lewati jika sudah repositori Git
git add -A && git commit -m "checkpoint awal sebelum vibe coding"
opencode
```

Pengenalan antarmuka dasar:

| Perintah/Fitur                   | Fungsi                                                                     |
| -------------------------------- | -------------------------------------------------------------------------- |
| Mode Plan dan Build (tombol Tab) | Plan: agent hanya merencanakan/membaca. Build: agent boleh mengubah berkas |
| /models                          | Ganti model                                                                |
| /init                            | Membuat berkas AGENTS.md berisi ringkasan proyek untuk agent               |
| /undo dan /redo                  | Membatalkan/mengulang perubahan agent                                      |
| /new                             | Memulai sesi baru (konteks bersih)                                         |
| @namaberkas                      | Menyertakan berkas tertentu ke dalam prompt                                |

Uji koneksi: ketik prompt sederhana, misalnya: Baca struktur proyek ini dan jelaskan secara singkat versi Laravel, daftar route, dan model yang ada. Jangan mengubah berkas apa pun.

Jika agent menjawab dengan benar, rantai MySQL, Laravel, OpenCode, 9Router, dan model sudah tersambung.

## 5. Praktikum 3: Menyiapkan Proyek dan Konteks untuk Agent

Agent bekerja jauh lebih baik jika konteks proyek jelas. Lakukan langkah berikut.

### 5.1 Pastikan proyek dan database siap

```bash
composer install
cp .env.example .env     # lewati jika .env sudah ada
php artisan key:generate
```

Atur .env:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_institusi
DB_USERNAME=root
DB_PASSWORD=
```

Buat database web_institusi di MySQL, lalu jalankan php artisan migrate untuk memastikan koneksi berhasil.

### 5.2 Buat berkas konteks AGENTS.md

Di OpenCode jalankan /init, lalu ganti/lengkapi isinya dengan aturan berikut (ini disebut guardrail, agar agent tidak melenceng):

```markdown
# Konteks Proyek
Website profil institusi (kampus/sekolah) Indonesia. Backend Laravel, view Blade, Tailwind CSS, Alpine.js, database MySQL.

# Aturan Wajib
1. Gunakan bahasa Indonesia untuk seluruh teks antarmuka dan komentar.
2. Ikuti konvensi Laravel: migration, model Eloquent, form request validation, resource controller, policy/permission.
3. Jangan menghapus fitur login/autentikasi yang sudah ada.
4. Jangan mengubah isi berkas .env dan jangan menulis kredensial ke kode.
5. Setiap fitur baru harus disertai seeder data contoh agar halaman tidak kosong.
6. Semua form wajib validasi server-side dan proteksi CSRF.
7. Upload gambar disimpan di storage publik (php artisan storage:link), validasi tipe dan ukuran.
8. Setelah selesai tiap tahap, jalankan: php artisan migrate:fresh --seed dan php artisan route:list, lalu laporkan hasilnya.
9. Kerjakan per tahap sesuai instruksi; jangan mengerjakan tahap berikutnya sebelum diminta.
```

Commit hasilnya: git add -A && git commit -m "tambah AGENTS.md".

## 6. Praktikum 4: Prompt Landing Page Profil Institusi

Cara pakai prompt: gunakan mode Plan terlebih dahulu agar agent menyusun rencana, baca rencananya, baru pindah ke mode Build. Salin satu prompt per sesi. Setelah tiap tahap, jalankan aplikasi (php artisan serve dan npm run dev), periksa di browser, lalu commit.

### Prompt 1: Audit proyek dan rencana (mode Plan)

```text
Periksa proyek Laravel ini tanpa mengubah berkas apa pun. Laporkan:
1. Versi Laravel dan PHP, paket yang terpasang (composer.json, package.json).
2. Route, controller, model, dan view yang ada, terutama landing page saat ini dan sistem login.
3. Apakah Tailwind CSS dan Alpine.js sudah terpasang dan terkonfigurasi di Vite.

Lalu susun rencana kerja bertahap untuk mengganti landing page lama dengan website profil institusi modern, beserta modul admin RBAC untuk mengelola kontennya. Rencana dibagi menjadi: (A) database dan seeder, (B) frontend publik, (C) RBAC, (D) CRUD admin per modul, (E) pengujian dan perapian. Tuliskan daftar berkas yang akan dibuat/diubah di tiap tahap. Jangan menulis kode dulu.
```

### Prompt 2: Database, model, dan seeder (mode Build)

```text
Kerjakan HANYA tahap A: database dan seeder.

Buat migration, model Eloquent, dan seeder untuk tabel konten berikut. Semua tabel memakai timestamps dan kolom is_active (boolean) bila relevan:

1. site_settings: nama institusi, singkatan, tagline, logo, alamat, telepon, email, jam layanan, tautan media sosial (facebook, instagram, youtube), teks footer.
2. hero_slides: judul, subjudul, gambar, teks tombol, tautan tombol, urutan.
3. leader_messages (sambutan pimpinan): nama pimpinan, jabatan, foto, isi sambutan.
4. news (berita): judul, slug unik, ringkasan, isi, gambar sampul, status (draft/published), tanggal terbit, penulis (user_id).
5. announcements (pengumuman): judul, slug unik, isi, lampiran berkas opsional, tanggal terbit, tanggal berakhir opsional, status.
6. vision_missions: jenis (visi/misi/tujuan), isi, urutan.
7. study_programs (program studi): nama, jenjang (D3/D4/S1/S2), slug, deskripsi, akreditasi, nama ketua prodi, gambar, urutan.
8. facilities (fasilitas): nama, deskripsi, gambar, urutan.
9. testimonials: nama, status/asal (mahasiswa/alumni/mitra), isi testimoni, foto, urutan.
10. system_links (tautan sistem informasi untuk footer): nama (misalnya SIAKAD, E-Learning, Perpustakaan, PMB), url, urutan.

Buat seeder dengan data contoh yang realistis berbahasa Indonesia (minimal 3 slide hero, 6 berita, 4 pengumuman, 5 prodi, 6 fasilitas, 4 testimoni, 5 tautan sistem). Untuk gambar, gunakan placeholder yang tidak bergantung pada internet (misalnya gambar SVG/lokal di public/images/placeholder).

Jalankan php artisan migrate:fresh --seed dan laporkan hasilnya. Jangan membuat controller atau view dulu.
```

### Prompt 3: Frontend landing page (mode Build)

```text
Kerjakan HANYA tahap B: frontend publik. Ganti landing page lama dengan website profil institusi modern bergaya situs kampus di Indonesia. Ambil seluruh konten dari database (tabel tahap A), bukan teks statis.

Tata letak (urut dari atas ke bawah):
1. Topbar kecil: telepon, email, tautan media sosial.
2. Navbar sticky: logo + nama institusi, menu (Beranda, Profil, Program Studi, Berita, Pengumuman, Fasilitas, Kontak), tombol Login. Responsif dengan menu hamburger (Alpine.js).
3. Hero slider: slide otomatis dari tabel hero_slides, dengan tombol next/prev dan indikator, gambar penuh dengan overlay gelap dan teks kontras.
4. Sambutan pimpinan: foto di kiri, nama, jabatan, dan kutipan sambutan di kanan, tombol Selengkapnya.
5. Berita terbaru: 3 sampai 6 kartu (gambar, tanggal, judul, ringkasan) + tombol Lihat Semua Berita.
6. Pengumuman: daftar ringkas bertanggal (hanya yang aktif dan belum berakhir) di samping/di bawah berita.
7. Visi dan misi: dua kolom/kartu dengan ikon.
8. Program studi: grid kartu dengan jenjang dan akreditasi.
9. Fasilitas: grid galeri dengan overlay nama fasilitas.
10. Testimoni: carousel atau grid kartu.
11. Footer 4 kolom: identitas dan alamat, tautan cepat, SISTEM INFORMASI (daftar tautan dari system_links, buka di tab baru), kontak dan media sosial; baris hak cipta di bawahnya.

Halaman tambahan: daftar berita + detail berita (berdasarkan slug), daftar pengumuman + detail, daftar program studi + detail.

Persyaratan desain: Tailwind CSS, palet warna utama diambil dari satu variabel warna yang mudah diganti (biru tua dan emas sebagai default), tipografi bersih, jarak antar seksi konsisten, mobile-first, kontras teks memadai, atribut alt pada gambar, lazy loading. Gunakan komponen Blade (layout utama, navbar, footer, kartu) agar tidak ada duplikasi kode. Pisahkan controller publik (HomeController, NewsController, dan seterusnya).

Setelah selesai: jalankan npm run build tanpa error, jelaskan cara menjalankannya, dan sebutkan daftar berkas yang dibuat/diubah.
```

Titik periksa (checklist reviewer): halaman terbuka tanpa error; semua seksi tampil dengan data seeder; tampilan baik di lebar ponsel (375px) dan desktop; tautan footer benar; tidak ada teks Lorem ipsum.

## 7. Praktikum 5: Prompt RBAC dan Modul Admin

### Prompt 4: RBAC (mode Build)

```text
Kerjakan HANYA tahap C: RBAC untuk panel admin website.

Gunakan paket spatie/laravel-permission (pasang via composer, publish migration, jalankan migrate). Pertahankan sistem login yang sudah ada.

Role yang dibuat lewat seeder:
- super_admin: akses penuh, termasuk kelola pengguna, role, dan pengaturan situs.
- admin_konten: kelola semua konten landing page (hero, sambutan, berita, pengumuman, visi-misi, prodi, fasilitas, testimoni, tautan sistem), tetapi TIDAK bisa kelola pengguna/role dan pengaturan situs.
- editor: hanya membuat dan mengubah berita dan pengumuman miliknya sendiri; tidak bisa menghapus dan tidak bisa mempublikasikan (status hanya draft).

Permission dengan pola nama modul.aksi, contoh: berita.lihat, berita.tambah, berita.ubah, berita.hapus, berita.terbitkan; lakukan hal sama untuk modul lain (pengumuman, hero, sambutan, visimisi, prodi, fasilitas, testimoni, tautansistem, pengguna, role, pengaturan).

Implementasi:
1. Seeder RolePermissionSeeder dan akun contoh: superadmin@contoh.test, admin@contoh.test, editor@contoh.test (kata sandi contoh: password, tampilkan peringatan di README bahwa wajib diganti di produksi).
2. Grup route /admin dengan middleware auth dan pengecekan role; setiap route CRUD dilindungi middleware permission atau Policy.
3. Layout admin (sidebar + topbar) berbasis Blade/Tailwind; menu sidebar hanya menampilkan item yang boleh diakses user (gunakan @can).
4. Halaman dashboard admin: ringkasan jumlah berita, pengumuman, prodi, fasilitas, serta daftar berita terbaru.
5. Modul Manajemen Pengguna (khusus super_admin): CRUD pengguna, tetapkan role, aktif/nonaktif.
6. Akses tanpa izin menghasilkan halaman 403 berbahasa Indonesia.
7. Pengguna biasa (tanpa role) tidak boleh masuk /admin.

Selesai: jalankan migrate:fresh --seed, tampilkan route:list untuk prefix admin, dan jelaskan matriks role terhadap permission dalam bentuk tabel.
```

### Prompt 5: CRUD admin per modul (mode Build)

Jalankan satu sesi per kelompok modul agar hasil lebih akurat.

```text
Kerjakan HANYA tahap D1: CRUD admin untuk modul Berita dan Pengumuman, memakai layout admin dan permission dari tahap C.

Untuk setiap modul buat: resource controller di namespace Admin, FormRequest untuk validasi, view index (tabel dengan pencarian, filter status, paginasi), create, edit, dan hapus dengan dialog konfirmasi.

Fitur khusus:
- Berita: unggah gambar sampul (maks 2 MB, jpg/png/webp), slug otomatis dari judul (unik), status draft/published, tanggal terbit, penulis otomatis dari user login. Role editor hanya melihat dan mengubah berita miliknya dan statusnya selalu draft.
- Pengumuman: lampiran berkas opsional (pdf/doc/docx, maks 5 MB), tanggal berakhir opsional.
- Pesan flash sukses/gagal berbahasa Indonesia, nilai lama tetap terisi saat validasi gagal.
- Ketika data dihapus, berkas gambar/lampiran terkait ikut dihapus dari storage.

Pastikan semua route dilindungi permission yang sesuai. Setelah selesai uji alur: tambah, ubah, hapus, dan akses oleh tiap role; laporkan hasilnya.
```

```text
Kerjakan HANYA tahap D2: CRUD admin untuk modul Hero Slider, Sambutan Pimpinan, Visi dan Misi, Program Studi, Fasilitas, Testimoni, dan Tautan Sistem Informasi.

Gunakan pola yang sama dengan tahap D1 (resource controller, FormRequest, view index/create/edit, permission). Fitur khusus:
- Hero Slider, Fasilitas, Program Studi, Testimoni, Tautan Sistem: kolom urutan dapat diubah (input angka atau tombol naik/turun), toggle aktif/nonaktif langsung dari tabel, unggah gambar dengan validasi.
- Sambutan Pimpinan: hanya satu data aktif; halaman admin berupa form edit tunggal (bukan daftar).
- Visi dan Misi: kelola per jenis (visi, misi, tujuan), daftar misi dapat ditambah dan diurutkan.
- Pengaturan Situs (khusus super_admin): form tunggal untuk site_settings (logo, identitas, kontak, media sosial, teks footer).

Perubahan dari admin harus langsung tampil di landing page. Setelah selesai, lakukan uji: ubah satu data di tiap modul lalu cek hasilnya di halaman publik; laporkan.
```

### Prompt 6: Pengujian dan perapian (mode Build)

```text
Kerjakan HANYA tahap E: pengujian dan perapian.

1. Tulis feature test (PHPUnit atau Pest, sesuai yang terpasang) untuk: halaman publik terbuka, login admin, akses /admin ditolak untuk guest dan user tanpa role, editor tidak bisa menghapus berita, admin_konten tidak bisa membuka manajemen pengguna, super_admin bisa semuanya. Jalankan php artisan test dan perbaiki kegagalan.
2. Tinjau keamanan dasar: mass assignment ($fillable), validasi upload, escaping output Blade (hindari {!! !!} kecuali konten yang disanitasi), CSRF pada semua form.
3. Tambahkan eager loading untuk menghindari N+1 pada halaman beranda dan daftar admin.
4. Pastikan halaman 404 dan 403 berbahasa Indonesia.
5. Perbarui README.md: cara instalasi, migrate dan seed, akun contoh per role, dan cara menjalankan aplikasi.

Laporkan ringkasan perubahan dan hasil php artisan test.
```

## 8. Tips Vibe Coding yang Baik

1. Satu tahap per sesi. Gunakan /new untuk konteks bersih. Konteks yang terlalu panjang membuat agent lupa aturan.

2. Plan dulu, Build kemudian. Baca rencana agent sebelum mengizinkan perubahan berkas.

3. Commit di setiap tahap. Jika hasil buruk, /undo atau git restore/git reset ke checkpoint terakhir.

4. Perbaikan lewat pesan spesifik. Contoh baik: "Slider di halaman beranda tidak berpindah otomatis; periksa script Alpine di komponen hero dan perbaiki." Contoh buruk: "Kok rusak?"

5. Tempel pesan error lengkap (dari terminal, storage/logs/laravel.log, atau console browser) beserta langkah yang menyebabkannya.

6. Jangan percaya, verifikasi. Jalankan sendiri, klik semua menu, uji dengan tiap role.

7. Jaga kerahasiaan. API key dan isi .env tidak dibagikan ke agent maupun repositori.

## 9. Pemecahan Masalah (Troubleshooting)

| Gejala                          | Kemungkinan penyebab                                      | Solusi                                                                                        |
| ------------------------------- | --------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| 9router tidak dikenali          | npm global belum masuk PATH                               | Buka terminal baru; cek npm config get prefix dan tambahkan ke PATH                           |
| Dashboard tidak terbuka         | Port 20128 dipakai aplikasi lain atau 9Router belum jalan | Jalankan ulang 9router, cek terminal untuk pesan error                                        |
| OpenCode: model tidak ditemukan | ID model salah ketik                                      | Salin ID persis dari dashboard 9Router dan samakan di opencode.json                           |
| Error 401/Unauthorized          | API key salah                                             | Salin ulang key dari dashboard, hubungkan ulang lewat /connect                                |
| Error 429/limit                 | Kuota model gratis habis atau dipakai ramai               | Ganti model atau aktifkan combo fallback; tunggu reset kuota                                  |
| Respons lambat/terputus         | Model gratis padat atau konteks sesi terlalu panjang      | Mulai sesi baru dengan /new, kecilkan lingkup prompt                                          |
| Gambar tidak tampil             | Belum storage:link                                        | Jalankan php artisan storage:link                                                             |
| Tampilan Tailwind tidak berubah | Vite belum berjalan                                       | Jalankan npm run dev atau npm run build                                                       |
| Error 403 di admin              | Role/permission belum di-seed                             | Jalankan php artisan migrate:fresh --seed; bersihkan cache php artisan permission:cache-reset |

## 10. Tugas dan Penilaian

### 10.1 Tugas

1. Selesaikan seluruh tahap praktikum dan tunjukkan website berjalan dengan data seeder.

2. Ubah identitas menjadi institusi Anda sendiri (nama, logo, warna, prodi, fasilitas) lewat panel admin, bukan lewat kode.

3. Tambahkan satu modul baru bebas (misalnya Galeri Kegiatan, Agenda, atau Mitra Kerja sama) menggunakan prompt buatan Anda sendiri, lengkap dengan permission dan CRUD-nya.

4. Kumpulkan: tautan repositori Git, tangkapan layar tiap seksi landing page dan tiap halaman admin, serta berkas PROMPT-LOG.md berisi prompt yang dipakai, model yang digunakan, dan kendala yang ditemui beserta cara mengatasinya.

### 10.2 Rubrik penilaian

| Komponen                                                              | Bobot |
| --------------------------------------------------------------------- | ----- |
| Setup 9Router, model, dan OpenCode berjalan                           | 10%   |
| Landing page lengkap, responsif, data dari database                   | 25%   |
| RBAC berfungsi sesuai matriks role                                    | 20%   |
| CRUD admin lengkap untuk seluruh modul                                | 20%   |
| Kualitas prompt dan PROMPT-LOG.md (spesifik, bertahap, ada guardrail) | 15%   |
| Modul tambahan mandiri                                                | 10%   |

### 10.3 Pertanyaan evaluasi

1. Apa perbedaan mode Plan dan Build pada OpenCode, dan kapan masing-masing dipakai?

2. Mengapa prompt dipecah menjadi tahap A sampai E dan bukan satu prompt panjang?

3. Jelaskan perbedaan role, permission, dan policy pada RBAC Laravel.

4. Sebutkan tiga risiko keamanan yang perlu diperiksa pada kode hasil agent.

5. Apa yang Anda lakukan jika agent menghasilkan kode yang terlihat benar tetapi gagal saat diuji?

## 11. Referensi

- Dokumentasi dan repositori 9Router: github.com/decolua/9router

- Dokumentasi OpenCode: opencode.ai/docs

- Dokumentasi Laravel: laravel.com/docs

- Spatie Laravel Permission: spatie.be/docs/laravel-permission

- Tailwind CSS: tailwindcss.com/docs dan Alpine.js: alpinejs.dev
