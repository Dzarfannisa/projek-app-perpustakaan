<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@toko.test',
            'password' => Hash::make('password'),
        ]);

        $makanan = Category::create(['name' => 'Makanan', 'description' => 'Makanan dan roti']);
        $minuman = Category::create(['name' => 'Minuman', 'description' => 'Minuman kemasan']);
        $atk     = Category::create(['name' => 'Alat Tulis', 'description' => 'Perlengkapan sekolah']);

        $items = [
            [$makanan, 'MKN-001', 'Roti Tawar', 15000, 30],
            [$makanan, 'MKN-002', 'Mie Instan', 3500, 100],
            [$minuman, 'MNM-001', 'Air Mineral', 4000, 80],
            [$minuman, 'MNM-002', 'Teh Botol', 5000, 60],
            [$atk, 'ATK-001', 'Pulpen', 3000, 50],
            [$atk, 'ATK-002', 'Buku Tulis', 7000, 40],
        ];

        foreach ($items as [$category, $sku, $name, $price, $stock]) {
            Product::create([
                'category_id' => $category->id,
                'sku' => $sku,
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
            ]);
        }

        Customer::create(['name' => 'Bany', 'phone' => '08123456789', 'address' => 'Surabaya']);
        Customer::create(['name' => 'Dewanda', 'phone' => '08129876543', 'address' => 'Sidoarjo']);
    }
}