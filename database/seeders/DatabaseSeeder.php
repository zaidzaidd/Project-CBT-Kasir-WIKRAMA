<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->whereIn('username', ['kasir01', 'kasir02'])->delete();

        User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Pemasaran',
                'email' => 'admin@wikrama.sch.id',
                'role' => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        foreach (Setting::defaults() as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $productsData = [
            ['nama_produk' => 'Donut', 'kategori' => 'Makanan', 'harga' => 3500, 'stok' => 24, 'gambar' => 'images/products/donut.svg'],
            ['nama_produk' => 'Mochi', 'kategori' => 'Makanan', 'harga' => 4500, 'stok' => 18, 'gambar' => 'images/products/mochi.svg'],
            ['nama_produk' => 'Risol Mayo', 'kategori' => 'Makanan', 'harga' => 5000, 'stok' => 20, 'gambar' => 'images/products/risol-mayo.svg'],
            ['nama_produk' => 'Kopi', 'kategori' => 'Minuman', 'harga' => 5000, 'stok' => 15, 'gambar' => 'images/products/kopi.svg'],
            ['nama_produk' => 'Cireng', 'kategori' => 'Makanan', 'harga' => 2500, 'stok' => 4, 'gambar' => 'images/products/cireng.svg'],
            ['nama_produk' => 'Keju Aroma', 'kategori' => 'Makanan', 'harga' => 4000, 'stok' => 3, 'gambar' => 'images/products/keju-aroma.svg'],
            ['nama_produk' => 'Cookies', 'kategori' => 'Makanan', 'harga' => 5000, 'stok' => 14, 'gambar' => 'images/products/cookies.svg'],
            ['nama_produk' => 'Lumpia Ubi Ungu', 'kategori' => 'Makanan', 'harga' => 3500, 'stok' => 0, 'gambar' => 'images/products/lumpia-ubi.svg'],
            ['nama_produk' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => 3000, 'stok' => 30, 'gambar' => 'images/products/es-teh.svg'],
            ['nama_produk' => 'Paket Hemat Snack + Kopi', 'kategori' => 'Paket Hemat', 'harga' => 8000, 'stok' => 12, 'gambar' => 'images/products/paket-hemat.svg'],
        ];

        foreach ($productsData as $item) {
            Product::query()->firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}
