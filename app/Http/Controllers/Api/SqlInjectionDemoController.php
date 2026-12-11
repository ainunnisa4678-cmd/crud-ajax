<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SqlInjectionDemoController extends Controller
{
    /**
     * Contoh implementasi yang RENTAN terhadap SQL Injection.
     *
     * Peringatan: Metode ini sengaja menggunakan penggabungan string langsung
     * ke dalam query SQL mentah untuk keperluan demonstrasi edukasi lokal.
     * Jangan pernah menggunakan pola seperti ini di kode produksi.
     */
    public function searchVulnerable(Request $request): JsonResponse
    {
        if (! app()->environment(['local', 'testing'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Endpoint demo rentan dinonaktifkan di luar environment local/testing.',
            ], 403);
        }

        $nim = (string) $request->query('nim', '');

        if ($nim === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter nim wajib diisi.',
            ], 422);
        }

        /**
         * CELAH KEAMANAN (SQL Injection):
         * Input pengguna ($nim) langsung disisipkan ke string SQL tanpa parameter binding.
         * Payload seperti `' OR '1'='1` akan mengubah logika WHERE sehingga seluruh baris dikembalikan.
         */
        $rawQuery = "SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE nim = '{$nim}'";
        $results = DB::select($rawQuery);

        return response()->json([
            'status' => 'vulnerable',
            'method' => 'Raw SQL String Concatenation (Tidak Aman)',
            'query_executed' => $rawQuery,
            'total' => count($results),
            'data' => $results,
        ], 200);
    }

    /**
     * Perbaikan implementasi pencarian mahasiswa menggunakan metode yang AMAN terhadap SQL Injection.
     *
     * Mendukung 3 pendekatan aman standar Laravel:
     * 1. Eloquent ORM (`eloquent`)
     * 2. Query Builder (`query_builder`)
     * 3. Raw SQL dengan Parameter Binding (`parameter_binding`)
     */
    public function searchSafe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50'],
            'method' => ['nullable', 'string', Rule::in(['eloquent', 'query_builder', 'parameter_binding'])],
        ], [
            'nim.required' => 'Parameter nim wajib diisi.',
            'nim.max' => 'Parameter nim maksimal 50 karakter.',
            'method.in' => 'Metode aman harus berupa eloquent, query_builder, atau parameter_binding.',
        ]);

        $nim = $validated['nim'];
        $method = $validated['method'] ?? 'eloquent';

        if ($method === 'query_builder') {
            $results = DB::table('mahasiswa')
                ->where('nim', '=', $nim)
                ->get(['id', 'nim', 'nama', 'jurusan', 'email']);
            $methodLabel = 'Laravel Query Builder (Prepared Statement)';
            $queryTemplate = 'DB::table("mahasiswa")->where("nim", "=", ?)->get()';
        } elseif ($method === 'parameter_binding') {
            $results = DB::select(
                'SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE nim = ?',
                [$nim]
            );
            $methodLabel = 'Raw SQL dengan Parameter Binding (?)';
            $queryTemplate = 'SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE nim = ?';
        } else {
            $results = Mahasiswa::query()
                ->where('nim', $nim)
                ->get(['id', 'nim', 'nama', 'jurusan', 'email']);
            $methodLabel = 'Eloquent ORM (Prepared Statement)';
            $queryTemplate = 'Mahasiswa::where("nim", ?)->get()';
        }

        return response()->json([
            'status' => 'safe',
            'method' => $methodLabel,
            'query_template' => $queryTemplate,
            'bound_parameter' => $nim,
            'total' => count($results),
            'data' => $results,
        ], 200);
    }
}
