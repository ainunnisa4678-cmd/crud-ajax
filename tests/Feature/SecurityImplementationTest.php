<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityImplementationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. SQL Injection: Pencarian pada MahasiswaController menggunakan Eloquent ORM parameter binding.
     */
    public function test_mahasiswa_search_endpoint_prevents_sql_injection(): void
    {
        Mahasiswa::factory()->create(['nim' => '20261001', 'nama' => 'Ani Wijaya']);
        Mahasiswa::factory()->create(['nim' => '20261002', 'nama' => 'Budi Santoso']);

        $response = $this->getJson('/api/mahasiswa?search='.urlencode("' OR '1'='1"));

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [],
            ]);
    }

    /**
     * 2. Validasi Input: Menolak NIM dengan karakter berbahaya dan email tidak valid.
     */
    public function test_input_validation_rejects_malicious_nim_and_invalid_email(): void
    {
        $response = $this->postJson('/api/mahasiswa', [
            'nim' => "2026' OR 1=1--",
            'nama' => 'A',
            'jurusan' => '',
            'email' => 'bukan-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nim', 'nama', 'jurusan', 'email']);
    }

    /**
     * 3. Cross-Site Scripting (XSS): Output Blade di-escape dan header keamanan HTTP diterapkan.
     */
    public function test_xss_payload_is_escaped_and_security_headers_are_set(): void
    {
        $payload = "<script>alert('XSS')</script>";

        $response = $this->followingRedirects()->post('/keamanan/xss-csrf', [
            'nama_pengirim' => 'Penguji Keamanan',
            'pesan' => $payload,
        ]);

        $response->assertStatus(200)
            ->assertDontSee($payload, false)
            ->assertSee('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-XSS-Protection', '1; mode=block');
    }

    /**
     * 4. CSRF Protection: Form menampilkan token CSRF dan middleware menolak request tanpa token.
     */
    public function test_csrf_token_is_rendered_on_forms_and_missing_token_is_rejected(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('name="_token"', false);

        $this->get('/register')
            ->assertStatus(200)
            ->assertSee('name="_token"', false);

        $this->get('/keamanan')
            ->assertStatus(200)
            ->assertSee('name="_token"', false);

        $this->app->instance('env', 'local');

        $response = $this->post('/keamanan/xss-csrf', [
            'nama_pengirim' => 'Penyerang',
            'pesan' => 'Request tanpa CSRF token',
        ]);

        $response->assertStatus(419);
    }

    /**
     * 5a. Authentication: Registrasi menyimpan password dalam bentuk hash, bukan plaintext.
     */
    public function test_user_can_register_and_password_is_hashed(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@kampus.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'baru@kampus.ac.id')->firstOrFail();

        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertSame(UserRole::User, $user->role);
    }

    /**
     * 5b. Authentication: Login valid berhasil dan logout menghapus sesi autentikasi.
     */
    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'login@kampus.ac.id',
            'password' => Hash::make('password123'),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'login@kampus.ac.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * 5c. Authorization (RBAC): Guest diarahkan ke login, User biasa ditolak (403) di Panel Admin, Admin diizinkan (200).
     */
    public function test_role_based_access_control_protects_dashboard_and_admin_panel(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');

        $regularUser = User::factory()->create(['role' => UserRole::User]);
        $this->actingAs($regularUser)
            ->get('/dashboard')
            ->assertStatus(200);

        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertStatus(403);

        $adminUser = User::factory()->admin()->create();
        $this->actingAs($adminUser)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Manajemen Role Pengguna');
    }

    /**
     * 5d. Authorization: Admin dapat mengubah role pengguna lain, sementara user biasa ditolak.
     */
    public function test_only_admin_can_update_user_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $targetUser = User::factory()->create(['role' => UserRole::User]);

        $this->actingAs($targetUser)
            ->patch("/admin/users/{$targetUser->id}/role", ['role' => UserRole::Admin->value])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->patch("/admin/users/{$targetUser->id}/role", ['role' => UserRole::Admin->value])
            ->assertRedirect();

        $this->assertSame(UserRole::Admin, $targetUser->fresh()->role);
    }
}
