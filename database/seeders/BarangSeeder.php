<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            [
                'nama_barang' => 'Keyboard Mechanical RGB',
                'kategori' => 'Aksesoris Komputer',
                'harga' => 350000.00,
                'stok' => 15,
            ],
            [
                'nama_barang' => 'Mouse Wireless Ergonomic',
                'kategori' => 'Aksesoris Komputer',
                'harga' => 120000.00,
                'stok' => 25,
            ],
            [
                'nama_barang' => 'Monitor LED 24 Inch IPS',
                'kategori' => 'Elektronik',
                'harga' => 1650000.00,
                'stok' => 8,
            ],
            [
                'nama_barang' => 'Headset Gaming Surround 7.1',
                'kategori' => 'Audio',
                'harga' => 280000.00,
                'stok' => 12,
            ],
            [
                'nama_barang' => 'Flashdisk 64GB USB 3.0',
                'kategori' => 'Penyimpanan',
                'harga' => 75000.00,
                'stok' => 4, // low stock test
            ],
        ];

        foreach ($barangs as $item) {
            Barang::create($item);
        }
    }
}
