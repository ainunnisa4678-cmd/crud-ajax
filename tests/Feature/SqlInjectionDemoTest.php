<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SqlInjectionDemoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan endpoint rentan berhasil dieksploitasi oleh payload SQL Injection tautologi.
     */
    public function test_vulnerable_endpoint_is_exploitable_by_sql_injection(): void
    {
        Mahasiswa::factory()->create([
            'nim' => '20260001',
            'nama' => 'Mahasiswa Pertama',
        ]);
        Mahasiswa::factory()->create([
            'nim' => '20260002',
            'nama' => 'Mahasiswa Kedua',
        ]);

        $payload = "' OR '1'='1";

        $response = $this->getJson('/api/sql-injection/vulnerable?nim='.urlencode($payload));

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'vulnerable',
                'total' => 2,
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    /**
     * Memastikan metode aman (Eloquent, Query Builder, Parameter Binding) kebal terhadap SQL Injection.
     */
    public function test_safe_endpoint_prevents_sql_injection_across_all_methods(): void
    {
        Mahasiswa::factory()->create([
            'nim' => '20260001',
            'nama' => 'Mahasiswa Pertama',
        ]);
        Mahasiswa::factory()->create([
            'nim' => '20260002',
            'nama' => 'Mahasiswa Kedua',
        ]);

        $payload = "' OR '1'='1";

        foreach (['eloquent', 'query_builder', 'parameter_binding'] as $method) {
            $response = $this->getJson('/api/sql-injection/safe?nim='.urlencode($payload).'&method='.$method);

            $response->assertStatus(200)
                ->assertJson([
                    'status' => 'safe',
                    'total' => 0,
                    'data' => [],
                ]);
        }
    }

    /**
     * Memastikan endpoint aman tetap mengembalikan data yang benar untuk input NIM valid.
     */
    public function test_safe_endpoint_returns_matching_student_for_valid_nim(): void
    {
        $mahasiswa = Mahasiswa::factory()->create([
            'nim' => '20269999',
            'nama' => 'Budi Aman',
            'jurusan' => 'Teknik Informatika',
            'email' => 'budi.aman@example.com',
        ]);

        foreach (['eloquent', 'query_builder', 'parameter_binding'] as $method) {
            $response = $this->getJson('/api/sql-injection/safe?nim=20269999&method='.$method);

            $response->assertStatus(200)
                ->assertJson([
                    'status' => 'safe',
                    'total' => 1,
                ])
                ->assertJsonFragment([
                    'id' => $mahasiswa->id,
                    'nim' => '20269999',
                    'nama' => 'Budi Aman',
                ]);
        }
    }

    /**
     * Memastikan validasi input menolak parameter nim yang kosong pada endpoint aman.
     */
    public function test_safe_endpoint_validates_empty_nim(): void
    {
        $response = $this->getJson('/api/sql-injection/safe');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nim']);
    }

    /**
     * Memastikan halaman demo SQL Injection dapat diakses.
     */
    public function test_sql_injection_demo_page_is_accessible(): void
    {
        $response = $this->get('/sql-injection-demo');

        $response->assertStatus(200)
            ->assertSee('Implementasi Rentan (Vulnerable)')
            ->assertSee('Perbaikan Aman (Prepared Statement)');
    }
}
