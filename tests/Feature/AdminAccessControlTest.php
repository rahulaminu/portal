<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout_and_failed_attempts_are_throttled(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin-test@uniga.ac.id',
            'password' => Hash::make('Rahasia#123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin-test@uniga.ac.id',
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'admin-test@uniga.ac.id',
            'password' => 'Rahasia#123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $user2 = User::factory()->admin()->create([
            'email' => 'admin2@uniga.ac.id',
            'password' => Hash::make('Rahasia#123'),
        ]);

        $this->post('/login', [
            'email' => $user2->email,
            'password' => 'Rahasia#123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user2);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_editor_is_forbidden_from_user_management_and_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();

        $this->actingAs($editor)->get('/admin/pengguna')
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
        $this->actingAs($editor)->post('/admin/pengguna', [])->assertForbidden();
        $this->actingAs($editor)->get('/admin/program-studi')->assertForbidden();
        $this->actingAs($editor)->get('/admin/hero-slider')->assertForbidden();
        $this->actingAs($editor)->get('/admin/halaman')->assertForbidden();
        $this->actingAs($editor)->get('/admin/fasilitas')->assertForbidden();
        $this->actingAs($editor)->get('/admin/testimoni')->assertForbidden();
        $this->actingAs($editor)->get('/admin/tautan')->assertForbidden();
    }

    public function test_editor_can_manage_posts_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/berita', [
            'title' => 'Berita Oleh Editor',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita',
            'content' => 'Konten berita lengkap dari editor.',
            'status' => Post::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Berita Oleh Editor',
            'type' => Post::TYPE_NEWS,
            'user_id' => $editor->id,
        ]);

        $this->actingAs($editor)->post('/admin/pengumuman', [
            'title' => 'Pengumuman Oleh Editor',
            'category' => 'Penting',
            'content' => 'Isi pengumuman penting.',
            'status' => Post::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Pengumuman Oleh Editor',
            'type' => Post::TYPE_ANNOUNCEMENT,
        ]);
    }
}
