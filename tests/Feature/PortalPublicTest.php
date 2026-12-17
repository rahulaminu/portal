<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_pages_render_database_content(): void
    {
        HeroSlide::factory()->create(['title' => 'Slide Kampus Utama']);
        Page::factory()->create(['slug' => 'sambutan', 'title' => 'Sambutan Rektor UNIGA']);
        Page::factory()->create([
            'slug' => 'visi-misi',
            'title' => 'Visi Misi UNIGA',
            'meta' => ['vision' => 'Visi Unggul', 'missions' => ['Misi Pertama']],
        ]);
        $news = Post::factory()->create(['title' => 'Berita Terbit Kampus', 'status' => Post::STATUS_PUBLISHED]);
        $announcement = Post::factory()->announcement()->create(['title' => 'Pengumuman Registrasi', 'status' => Post::STATUS_PUBLISHED]);
        $program = StudyProgram::factory()->create(['name' => 'Teknik Informatika', 'faculty' => 'Fakultas Teknik']);
        $facility = Facility::factory()->create(['name' => 'Perpustakaan Pusat']);
        $testimonial = Testimonial::factory()->create(['name' => 'Alumni Berprestasi']);
        $link = SiteLink::factory()->create(['label' => 'SIAKAD Cloud', 'group' => SiteLink::GROUP_FOOTER]);

        $this->get('/')->assertOk()
            ->assertSee('Slide Kampus Utama')
            ->assertSee('Sambutan Rektor UNIGA')
            ->assertSee($news->title)
            ->assertSee($announcement->title)
            ->assertSee($program->faculty)
            ->assertSee($facility->name)
            ->assertSee($testimonial->name)
            ->assertSee($link->label);

        $this->get('/profil')->assertOk()->assertSee('Visi Unggul')->assertSee('Misi Pertama');
        $this->get('/program-studi')->assertOk()->assertSee('Teknik Informatika');
        $this->get('/fasilitas')->assertOk()->assertSee('Perpustakaan Pusat');
        $this->get('/berita')->assertOk()->assertSee('Berita Terbit Kampus');
        $this->get(route('posts.show', $news))->assertOk()->assertSee(explode("\n", $news->content)[0]);
    }

    public function test_draft_posts_are_hidden_from_public(): void
    {
        $draft = Post::factory()->draft()->create(['title' => 'Artikel Draf Rahasia']);

        $this->get('/berita')->assertOk()->assertDontSee('Artikel Draf Rahasia');
        $this->get(route('posts.show', $draft))
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_public_search_filters_posts_and_study_programs(): void
    {
        Post::factory()->create(['title' => 'Inovasi Fitofarmaka UNIGA', 'status' => Post::STATUS_PUBLISHED]);
        Post::factory()->create(['title' => 'Kegiatan Olahraga Mahasiswa', 'status' => Post::STATUS_PUBLISHED]);

        $this->get('/berita?q=fitofarmaka')
            ->assertOk()
            ->assertSee('Inovasi Fitofarmaka UNIGA')
            ->assertDontSee('Kegiatan Olahraga Mahasiswa');

        StudyProgram::factory()->create(['name' => 'Farmasi Klinis']);
        StudyProgram::factory()->create(['name' => 'Akuntansi Syariah']);

        $this->get('/program-studi?q=farmasi')
            ->assertOk()
            ->assertSee('Farmasi Klinis')
            ->assertDontSee('Akuntansi Syariah');
    }
}
