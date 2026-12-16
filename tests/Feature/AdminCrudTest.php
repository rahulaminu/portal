<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_posts_with_unique_slug_and_image_upload(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = User::factory()->admin()->create();
        $file = UploadedFile::fake()->image('sampul.jpg', 800, 450);

        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Kuliah Umum Perdana',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan kuliah umum',
            'content' => 'Isi lengkap kuliah umum perdana.',
            'status' => Post::STATUS_PUBLISHED,
            'image' => $file,
        ])->assertRedirect(route('admin.posts.index'));

        $first = Post::query()->where('title', 'Kuliah Umum Perdana')->firstOrFail();
        $this->assertSame('kuliah-umum-perdana', $first->slug);
        Storage::disk('public')->assertExists($first->image_path);

        // Duplicate title produces unique slug
        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Kuliah Umum Perdana',
            'category' => 'Akademik',
            'content' => 'Versi kedua.',
            'status' => Post::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'kuliah-umum-perdana-2']);

        // Saved content appears on public site
        $this->get('/')->assertOk()->assertSee('Kuliah Umum Perdana');

        // Delete removes DB record and file
        $this->actingAs($admin)->delete(route('admin.posts.destroy', $first))
            ->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $first->id]);
        Storage::disk('public')->assertMissing($first->image_path);
    }

    public function test_admin_can_manage_all_portal_modules_and_users(): void
    {
        $admin = User::factory()->admin()->create();
        $sambutan = Page::factory()->create(['slug' => 'sambutan']);

        $this->actingAs($admin)->put(route('admin.pages.update', $sambutan), [
            'title' => 'Sambutan Diperbarui',
            'subtitle' => 'Sambutan Pimpinan',
            'content' => 'Isi sambutan terbaru.',
            'leader_name' => 'Prof. Ahmad',
            'leader_title' => 'Rektor UNIGA',
            'is_published' => true,
        ])->assertRedirect(route('admin.pages.edit', $sambutan));

        $this->assertDatabaseHas('pages', ['id' => $sambutan->id, 'title' => 'Sambutan Diperbarui']);

        $this->actingAs($admin)->post('/admin/hero-slider', [
            'badge' => 'PMB 2027',
            'title' => 'Slide Baru',
            'subtitle' => 'Subjudul slide',
            'is_active' => true,
        ])->assertRedirect(route('admin.hero-slides.index'));

        $this->actingAs($admin)->post('/admin/program-studi', [
            'code' => 'FT-SIP',
            'name' => 'Teknik Sipil',
            'faculty' => 'Fakultas Teknik',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'description' => 'Program studi teknik sipil.',
            'is_active' => true,
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->actingAs($admin)->post('/admin/fasilitas', [
            'name' => 'Lab Komputer Terpadu',
            'category' => 'Riset',
            'description' => 'Fasilitas praktikum pemrograman.',
            'is_active' => true,
        ])->assertRedirect(route('admin.facilities.index'));

        $this->actingAs($admin)->post('/admin/testimoni', [
            'name' => 'Budi Santoso',
            'role_label' => 'Alumni 2024',
            'quote' => 'Pengalaman belajar yang sangat baik.',
            'is_active' => true,
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->actingAs($admin)->post('/admin/tautan', [
            'label' => 'E-Library UNIGA',
            'url' => 'https://library.uniga.ac.id',
            'group' => 'footer',
            'is_active' => true,
        ])->assertRedirect(route('admin.site-links.index'));

        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@uniga.ac.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'Password#2026',
            'password_confirmation' => 'Password#2026',
        ])->assertRedirect(route('admin.users.index'));

        $createdEditor = User::query()->where('email', 'editor-baru@uniga.ac.id')->firstOrFail();
        $this->assertTrue(Hash::check('Password#2026', $createdEditor->password));
        $this->assertSame(User::ROLE_EDITOR, $createdEditor->role);
    }
}
