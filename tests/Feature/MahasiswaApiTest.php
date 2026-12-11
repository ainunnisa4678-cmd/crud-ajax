<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Mengambil daftar seluruh data mahasiswa (GET /api/mahasiswa).
     */
    public function test_can_get_all_mahasiswa(): void
    {
        Mahasiswa::factory()->count(3)->create();

        $response = $this->getJson('/api/mahasiswa');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['id', 'nim', 'nama', 'jurusan', 'email', 'created_at', 'updated_at'],
                ],
            ])
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    /**
     * Test 2: Mengambil satu data mahasiswa berdasarkan ID (GET /api/mahasiswa/{id}).
     */
    public function test_can_get_single_mahasiswa(): void
    {
        $mahasiswa = Mahasiswa::factory()->create([
            'nim' => '20260001',
            'nama' => 'Ahmad Dahlan',
            'jurusan' => 'Teknik Informatika',
            'email' => 'ahmad@example.com',
        ]);

        $response = $this->getJson('/api/mahasiswa/'.$mahasiswa->id);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $mahasiswa->id,
                    'nim' => '20260001',
                    'nama' => 'Ahmad Dahlan',
                    'jurusan' => 'Teknik Informatika',
                    'email' => 'ahmad@example.com',
                ],
            ]);
    }

    /**
     * Test 3: Menambah data mahasiswa dengan payload valid (POST /api/mahasiswa).
     */
    public function test_can_create_mahasiswa(): void
    {
        $payload = [
            'nim' => '20261010',
            'nama' => 'Siti Nurhaliza',
            'jurusan' => 'Sistem Informasi',
            'email' => 'siti@example.com',
        ];

        $response = $this->postJson('/api/mahasiswa', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Data mahasiswa berhasil ditambahkan.',
                'data' => [
                    'nim' => '20261010',
                    'nama' => 'Siti Nurhaliza',
                    'jurusan' => 'Sistem Informasi',
                    'email' => 'siti@example.com',
                ],
            ]);

        $this->assertDatabaseHas('mahasiswa', [
            'nim' => '20261010',
            'email' => 'siti@example.com',
        ]);
    }

    /**
     * Test 4: Validasi data saat penambahan gagal (POST /api/mahasiswa dengan input kosong).
     */
    public function test_validation_fails_when_creating_with_empty_data(): void
    {
        $response = $this->postJson('/api/mahasiswa', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nim', 'nama', 'jurusan', 'email']);
    }

    /**
     * Test 4b: Validasi keunikan NIM dan email saat penambahan (POST /api/mahasiswa).
     */
    public function test_validation_fails_when_nim_or_email_already_exists(): void
    {
        Mahasiswa::factory()->create([
            'nim' => '20261010',
            'email' => 'existing@example.com',
        ]);

        $response = $this->postJson('/api/mahasiswa', [
            'nim' => '20261010',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Komputer',
            'email' => 'existing@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nim', 'email']);
    }

    /**
     * Test 5: Mengubah data mahasiswa (PUT /api/mahasiswa/{id}).
     */
    public function test_can_update_mahasiswa(): void
    {
        $mahasiswa = Mahasiswa::factory()->create([
            'nim' => '20260002',
            'nama' => 'Nama Lama',
            'jurusan' => 'Jurusan Lama',
            'email' => 'lama@example.com',
        ]);

        $updatedPayload = [
            'nim' => '20260002', // Tetap sama
            'nama' => 'Nama Baru',
            'jurusan' => 'Jurusan Baru',
            'email' => 'lama@example.com', // Tetap sama
        ];

        $response = $this->putJson('/api/mahasiswa/'.$mahasiswa->id, $updatedPayload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Data mahasiswa berhasil diperbarui.',
                'data' => [
                    'id' => $mahasiswa->id,
                    'nama' => 'Nama Baru',
                    'jurusan' => 'Jurusan Baru',
                ],
            ]);

        $this->assertDatabaseHas('mahasiswa', [
            'id' => $mahasiswa->id,
            'nama' => 'Nama Baru',
            'jurusan' => 'Jurusan Baru',
        ]);
    }

    /**
     * Test 6: Menghapus data mahasiswa (DELETE /api/mahasiswa/{id}).
     */
    public function test_can_delete_mahasiswa(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();

        $response = $this->deleteJson('/api/mahasiswa/'.$mahasiswa->id);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Data mahasiswa berhasil dihapus.',
            ]);

        $this->assertDatabaseMissing('mahasiswa', [
            'id' => $mahasiswa->id,
        ]);
    }

    /**
     * Test 7: Respon 404 ketika ID mahasiswa tidak ditemukan.
     */
    public function test_returns_404_when_mahasiswa_not_found(): void
    {
        $this->getJson('/api/mahasiswa/99999')->assertStatus(404);
        $this->putJson('/api/mahasiswa/99999', [
            'nim' => '123',
            'nama' => 'Test',
            'jurusan' => 'Test',
            'email' => 'test@example.com',
        ])->assertStatus(404);
        $this->deleteJson('/api/mahasiswa/99999')->assertStatus(404);
    }

    /**
     * Test 8: Halaman utama mengembalikan status 200 dan memuat view mahasiswa.
     */
    public function test_main_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Data Mahasiswa')
            ->assertSee('Daftar Mahasiswa')
            ->assertSee('Tambah Mahasiswa');
    }
}
