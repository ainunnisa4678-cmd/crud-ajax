<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar semua barang.
     * GET /api/barangs
     */
    public function index(): JsonResponse
    {
        $barangs = Barang::orderBy('id', 'desc')->get();

        return response()->json([
            'message' => 'Daftar data barang berhasil diambil',
            'data' => $barangs,
        ], 200);
    }

    /**
     * Menyimpan barang baru ke database.
     * POST /api/barangs
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang = Barang::create($validated);

        return response()->json([
            'message' => 'Data barang berhasil ditambahkan',
            'data' => $barang,
        ], 201);
    }

    /**
     * Menampilkan detail satu barang berdasarkan ID.
     * GET /api/barangs/{id}
     */
    public function show(string|int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'message' => 'Data barang tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail data barang berhasil diambil',
            'data' => $barang,
        ], 200);
    }

    /**
     * Memperbarui data barang berdasarkan ID.
     * PUT/PATCH /api/barangs/{id}
     */
    public function update(Request $request, string|int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'message' => 'Data barang tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        return response()->json([
            'message' => 'Data barang berhasil diperbarui',
            'data' => $barang,
        ], 200);
    }

    /**
     * Menghapus data barang berdasarkan ID.
     * DELETE /api/barangs/{id}
     */
    public function destroy(string|int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'message' => 'Data barang tidak ditemukan',
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'message' => 'Data barang berhasil dihapus',
        ], 200);
    }
}
