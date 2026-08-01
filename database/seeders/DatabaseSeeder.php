<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 5 Kategori Dummy
        $categories = [
            'Makanan & Minuman',
            'Kebutuhan Dapur',
            'Perawatan Diri',
            'Pembersih Rumah',
            'Alat Tulis & Kantor'
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // 2. Buat 25 Produk Dummy
        $products = [
            ['category_id' => 1, 'name' => 'Indomie Goreng Spesial', 'price' => 3100, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Susu UHT Cokelat 250ml', 'price' => 7000, 'stock' => 30],
            ['category_id' => 1, 'name' => 'Kopi Kapal Api 165g', 'price' => 14500, 'stock' => 20],
            ['category_id' => 1, 'name' => 'Roti Tawar Kupas', 'price' => 16000, 'stock' => 15],
            ['category_id' => 1, 'name' => 'Air Mineral 600ml', 'price' => 3500, 'stock' => 100],

            ['category_id' => 2, 'name' => 'Minyak Goreng 2L', 'price' => 35000, 'stock' => 25],
            ['category_id' => 2, 'name' => 'Beras Premium 5kg', 'price' => 72000, 'stock' => 10],
            ['category_id' => 2, 'name' => 'Gula Pasir 1kg', 'price' => 17500, 'stock' => 40],
            ['category_id' => 2, 'name' => 'Garam Halus 500g', 'price' => 5000, 'stock' => 60],
            ['category_id' => 2, 'name' => 'Kecap Manis 520ml', 'price' => 22000, 'stock' => 18],

            ['category_id' => 3, 'name' => 'Sabun Mandi Cair 450ml', 'price' => 24000, 'stock' => 22],
            ['category_id' => 3, 'name' => 'Shampoo Anti Ketombe 160ml', 'price' => 28500, 'stock' => 14],
            ['category_id' => 3, 'name' => 'Pasta Gigi Herbal 190g', 'price' => 18000, 'stock' => 35],
            ['category_id' => 3, 'name' => 'Sikat Gigi Extra Soft', 'price' => 12500, 'stock' => 45],
            ['category_id' => 3, 'name' => 'Pembersih Wajah 100ml', 'price' => 32000, 'stock' => 12],

            ['category_id' => 4, 'name' => 'Deterjen Bubuk 800g', 'price' => 21000, 'stock' => 28],
            ['category_id' => 4, 'name' => 'Sabun Cuci Piring 780ml', 'price' => 15500, 'stock' => 50],
            ['category_id' => 4, 'name' => 'Pembersih Lantai 800ml', 'price' => 14000, 'stock' => 30],
            ['category_id' => 4, 'name' => 'Pewangi Pakaian 780ml', 'price' => 19000, 'stock' => 25],
            ['category_id' => 4, 'name' => 'Tisu Wajah 250 sheets', 'price' => 13500, 'stock' => 40],

            ['category_id' => 5, 'name' => 'Buku Tulis A5 50 Lembar', 'price' => 5000, 'stock' => 80],
            ['category_id' => 5, 'name' => 'Pulpen Hitam 0.5mm', 'price' => 3500, 'stock' => 120],
            ['category_id' => 5, 'name' => 'Pensil 2B Pack', 'price' => 15000, 'stock' => 30],
            ['category_id' => 5, 'name' => 'Penghapus Hitam', 'price' => 2500, 'stock' => 90],
            ['category_id' => 5, 'name' => 'Map Dokumen A4', 'price' => 8000, 'stock' => 40],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}