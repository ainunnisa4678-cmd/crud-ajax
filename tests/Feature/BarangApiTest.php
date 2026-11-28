<?php

namespace Tests\Feature;

use App\Models\Barang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Menampilkan semua data barang (GET /api/barangs).
     */
    public function test_can_get_all_barangs(): void
    {
        Barang::create([
            'nama_barang' => 'Mouse Wireless',
            'kategori' => 'Aksesoris Komputer',
            'harga' => 85000,
            'stok' => 20,
        ]);

        $response = $this->getJson('/api/barangs');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => ['id', 'nama_barang', 'kategori', 'harga', 'stok', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonFragment(['nama_barang' => 'Mouse Wireless']);
    }

    /**
     * Test 2: Menambahkan barang baru (POST /api/barangs).
     */
    public function test_can_create_barang(): void
    {
        $payload = [
            'nama_barang' => 'Keyboard Mechanical',
            'kategori' => 'Aksesoris Komputer',
            'harga' => 350000,
            'stok' => 15,
        ];

        $response = $this->postJson('/api/barangs', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Data barang berhasil ditambahkan',
                'data' => [
                    'nama_barang' => 'Keyboard Mechanical',
                    'kategori' => 'Aksesoris Komputer',
                    'stok' => 15,
                ]
            ]);

        $this->assertDatabaseHas('barangs', [
            'nama_barang' => 'Keyboard Mechanical',
            'kategori' => 'Aksesoris Komputer',
            'stok' => 15,
        ]);
    }

    /**
     * Test 3: Melihat detail barang (GET /api/barangs/{id}).
     */
    public function test_can_get_single_barang(): void
    {
        $barang = Barang::create([
            'nama_barang' => 'Monitor 24 Inch',
            'kategori' => 'Elektronik',
            'harga' => 1450000,
            'stok' => 8,
        ]);

        $response = $this->getJson("/api/barangs/{$barang->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Detail data barang berhasil diambil',
                'data' => [
                    'id' => $barang->id,
                    'nama_barang' => 'Monitor 24 Inch',
                ]
            ]);
    }

    /**
     * Test 3b: Melihat detail barang tidak ditemukan (404 Not Found).
     */
    public function test_get_non_existent_barang_returns_404(): void
    {
        $response = $this->getJson('/api/barangs/9999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Data barang tidak ditemukan',
            ]);
    }

    /**
     * Test 4: Mengubah data barang (PUT /api/barangs/{id}).
     */
    public function test_can_update_barang(): void
    {
        $barang = Barang::create([
            'nama_barang' => 'Headset Gaming',
            'kategori' => 'Audio',
            'harga' => 200000,
            'stok' => 5,
        ]);

        $updatedPayload = [
            'nama_barang' => 'Headset Gaming Pro RGB',
            'kategori' => 'Audio & Periferal',
            'harga' => 250000,
            'stok' => 12,
        ];

        $response = $this->putJson("/api/barangs/{$barang->id}", $updatedPayload);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Data barang berhasil diperbarui',
                'data' => [
                    'id' => $barang->id,
                    'nama_barang' => 'Headset Gaming Pro RGB',
                    'kategori' => 'Audio & Periferal',
                    'stok' => 12,
                ]
            ]);

        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'nama_barang' => 'Headset Gaming Pro RGB',
            'stok' => 12,
        ]);
    }

    /**
     * Test 5: Menghapus data barang (DELETE /api/barangs/{id}).
     */
    public function test_can_delete_barang(): void
    {
        $barang = Barang::create([
            'nama_barang' => 'Barang Dihapus',
            'kategori' => 'Lainnya',
            'harga' => 10000,
            'stok' => 1,
        ]);

        $response = $this->deleteJson("/api/barangs/{$barang->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Data barang berhasil dihapus',
            ]);

        $this->assertDatabaseMissing('barangs', [
            'id' => $barang->id,
        ]);
    }

    /**
     * Test 6: Menguji validasi dengan data kosong / tidak valid (HTTP 422).
     */
    public function test_validation_fails_when_fields_are_invalid(): void
    {
        $response = $this->postJson('/api/barangs', [
            'nama_barang' => '',
            'kategori' => '',
            'harga' => -500,
            'stok' => 'bukan_angka',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama_barang', 'kategori', 'harga', 'stok']);
    }

    /**
     * Test 7: Memeriksa halaman web frontend bisa diakses.
     */
    public function test_frontend_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Manajemen Data Barang')
            ->assertSee('Daftar Barang');
    }
}
