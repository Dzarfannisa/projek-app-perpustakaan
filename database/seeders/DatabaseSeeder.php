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
        User::firstOrCreate(
            ['email' => 'kasir@toko.test'],
            [
                'name' => 'Beauty Advisor',
                'password' => Hash::make('password'),
            ]
        );

        $skincare = Category::firstOrCreate(['name' => 'Skincare']);
        $makeup   = Category::firstOrCreate(['name' => 'Makeup']);
        $bodycare = Category::firstOrCreate(['name' => 'Body & Lip Care']);
        $tools    = Category::firstOrCreate(['name' => 'Beauty Tools']);

        $products = [
            ['sku' => 'SKN-001', 'category_id' => $skincare->id, 'name' => 'COSRX Low pH Good Morning Cleanser 50ml', 'price' => 48500, 'stock' => 25],
            ['sku' => 'SKN-002', 'category_id' => $skincare->id, 'name' => 'LANEIGE Cream Skin Cerapeptide Refiner 170ml', 'price' => 357000, 'stock' => 12],
            ['sku' => 'SKN-003', 'category_id' => $skincare->id, 'name' => 'SKINTIFIC 5X Ceramide Barrier Moisture Gel 30g', 'price' => 139000, 'stock' => 30],
            ['sku' => 'SKN-004', 'category_id' => $skincare->id, 'name' => 'AZARINE Hydrasoothe Sunscreen Gel SPF45', 'price' => 65000, 'stock' => 40],
            ['sku' => 'MKP-001', 'category_id' => $makeup->id,   'name' => 'MAYBELLINE Superstay Vinyl Ink Lip Cream', 'price' => 119000, 'stock' => 20],
            ['sku' => 'MKP-002', 'category_id' => $makeup->id,   'name' => 'MAKE OVER Powerstay Matte Powder Foundation', 'price' => 185000, 'stock' => 15],
            ['sku' => 'BDY-001', 'category_id' => $bodycare->id, 'name' => 'MEDIHEAL Pantenolips Healbalm 10ml', 'price' => 49500, 'stock' => 35],
            ['sku' => 'TLS-001', 'category_id' => $tools->id,    'name' => 'DERMA ANGEL Acne Beauty Patch Hologram (12s)', 'price' => 19500, 'stock' => 50],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['sku' => $item['sku']], $item);
        }

        Customer::firstOrCreate(['phone' => '081234567890'], ['name' => 'Nadia Putri (VIP Member)']);
        Customer::firstOrCreate(['phone' => '081298765432'], ['name' => 'Alya Rahma']);
    }
}