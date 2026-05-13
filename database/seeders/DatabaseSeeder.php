<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Data Users (Semua Role)
        // Password default untuk semua user: password123
        DB::table('users')->insert([
            ['name' => 'Owner Cafe', 'username' => 'owner', 'password' => Hash::make('password123'), 'role' => 'owner', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kasir Satu', 'username' => 'kasir', 'password' => Hash::make('password123'), 'role' => 'kasir', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dapur Utama', 'username' => 'kitchen', 'password' => Hash::make('password123'), 'role' => 'kitchen', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Admin Sistem', 'username' => 'admin', 'password' => Hash::make('password123'), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. Data Menus
        DB::table('menus')->insert([
            ['name' => 'Kopi Susu Gula Aren', 'category' => 'drink', 'price' => 22000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Americano', 'category' => 'drink', 'price' => 18000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cappuccino', 'category' => 'drink', 'price' => 20000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Latte', 'category' => 'drink', 'price' => 21000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Matcha Latte', 'category' => 'drink', 'price' => 23000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['name' => 'Es Teh Manis', 'category' => 'drink', 'price' => 8000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Lemon Tea', 'category' => 'drink', 'price' => 12000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Milkshake Coklat', 'category' => 'drink', 'price' => 18000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Thai Tea', 'category' => 'drink', 'price' => 16000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Taro Latte', 'category' => 'drink', 'price' => 17000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['name' => 'Nasi Goreng Spesial', 'category' => 'food', 'price' => 30000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Mie Goreng Ayam', 'category' => 'food', 'price' => 25000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ayam Geprek', 'category' => 'food', 'price' => 22000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sate Ayam', 'category' => 'food', 'price' => 28000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Spaghetti Bolognese', 'category' => 'food', 'price' => 27000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['name' => 'French Fries', 'category' => 'snack', 'price' => 15000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Chicken Wings', 'category' => 'snack', 'price' => 20000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pisang Goreng', 'category' => 'snack', 'price' => 12000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Onion Rings', 'category' => 'snack', 'price' => 15000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Roti Bakar Coklat', 'category' => 'snack', 'price' => 10000, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Data Inventory (Master Bahan)
        DB::table('inventory')->insert([
            ['item_name' => 'Biji Kopi Arabica', 'category' => 'Coffee', 'unit' => 'Gram', 'qty' => 5000, 'threshold' => 1000, 'max_qty' => 10000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Biji Kopi Robusta', 'category' => 'Coffee', 'unit' => 'Gram', 'qty' => 3000, 'threshold' => 800, 'max_qty' => 8000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Teh Celup Earl Grey', 'category' => 'Tea', 'unit' => 'Pcs', 'qty' => 200, 'threshold' => 50, 'max_qty' => 500, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Matcha Powder', 'category' => 'Tea', 'unit' => 'Gram', 'qty' => 800, 'threshold' => 200, 'max_qty' => 2000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Susu UHT Full Cream', 'category' => 'Dairy', 'unit' => 'Liter', 'qty' => 10, 'threshold' => 3, 'max_qty' => 10, 'type' => 'Raw Materials', 'storage_location' => 'Refrigerator 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Susu Oat', 'category' => 'Dairy', 'unit' => 'Liter', 'qty' => 6, 'threshold' => 2, 'max_qty' => 10, 'type' => 'Raw Materials', 'storage_location' => 'Refrigerator 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Heavy Cream', 'category' => 'Dairy', 'unit' => 'Liter', 'qty' => 4, 'threshold' => 1, 'max_qty' => 8, 'type' => 'Raw Materials', 'storage_location' => 'Refrigerator 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Gula Pasir', 'category' => 'Sweetener', 'unit' => 'Gram', 'qty' => 10000, 'threshold' => 2000, 'max_qty' => 20000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Simple Syrup', 'category' => 'Sweetener', 'unit' => 'ml', 'qty' => 3000, 'threshold' => 500, 'max_qty' => 5000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Sirup Karamel', 'category' => 'Sweetener', 'unit' => 'ml', 'qty' => 1500, 'threshold' => 300, 'max_qty' => 3000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Sirup Vanilla', 'category' => 'Sweetener', 'unit' => 'ml', 'qty' => 1200, 'threshold' => 300, 'max_qty' => 3000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Sirup Hazelnut', 'category' => 'Sweetener', 'unit' => 'ml', 'qty' => 900, 'threshold' => 200, 'max_qty' => 2000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Cup Plastik 16oz', 'category' => 'Packaging', 'unit' => 'Pcs', 'qty' => 500, 'threshold' => 100, 'max_qty' => 1000, 'type' => 'Packaging', 'storage_location' => 'Storage Room', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Cup Kertas 8oz', 'category' => 'Packaging', 'unit' => 'Pcs', 'qty' => 300, 'threshold' => 80, 'max_qty' => 800, 'type' => 'Packaging', 'storage_location' => 'Storage Room', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Sedotan', 'category' => 'Packaging', 'unit' => 'Pcs', 'qty' => 1000, 'threshold' => 200, 'max_qty' => 2000, 'type' => 'Packaging', 'storage_location' => 'Storage Room', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Lid Cup Plastik', 'category' => 'Packaging', 'unit' => 'Pcs', 'qty' => 500, 'threshold' => 100, 'max_qty' => 1000, 'type' => 'Packaging', 'storage_location' => 'Storage Room', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Paper Bag', 'category' => 'Packaging', 'unit' => 'Pcs', 'qty' => 150, 'threshold' => 30, 'max_qty' => 300, 'type' => 'Packaging', 'storage_location' => 'Storage Room', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Tepung Terigu', 'category' => 'Food', 'unit' => 'Gram', 'qty' => 8000, 'threshold' => 1500, 'max_qty' => 15000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 1', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Telur Ayam', 'category' => 'Food', 'unit' => 'Pcs', 'qty' => 60, 'threshold' => 12, 'max_qty' => 120, 'type' => 'Raw Materials', 'storage_location' => 'Refrigerator 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Mentega', 'category' => 'Food', 'unit' => 'Gram', 'qty' => 2000, 'threshold' => 500, 'max_qty' => 5000, 'type' => 'Raw Materials', 'storage_location' => 'Refrigerator 2', 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Coklat Bubuk', 'category' => 'Food', 'unit' => 'Gram', 'qty' => 1500, 'threshold' => 300, 'max_qty' => 3000, 'type' => 'Raw Materials', 'storage_location' => 'Dry Storage 2', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Data Inventory Batches (Stok masuk pertama - FIFO)
        DB::table('inventory_batches')->insert([
            ['inventory_id' => 1, 'qty' => 5000,  'price' => 150000, 'expiration_date' => '2026-12-31', 'created_at' => $now, 'updated_at' => $now],
            ['inventory_id' => 2, 'qty' => 10000,  'price' => 180000, 'expiration_date' => '2026-06-30', 'created_at' => $now, 'updated_at' => $now],
            ['inventory_id' => 3, 'qty' => 500,'price' => 50000, 'expiration_date' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Data Dummy Transaksi (Biar frontend React/Tailwind-nya nanti langsung kelihatan ada data)
        DB::table('orders')->insert([
            ['order_code' => 'ORD152026', 'status' => 'pending', 'total_price' => 37000, 'payment_method' => 'qris', 'created_by' => 2, 'created_at' => $now, 'updated_at' => $now]
        ]);

        DB::table('order_items')->insert([
            ['order_id' => 1, 'menu_id' => 1, 'qty' => 1, 'price' => 22000, 'subtotal' => 22000, 'created_at' => $now, 'updated_at' => $now],
            ['order_id' => 1, 'menu_id' => 4, 'qty' => 1, 'price' => 15000, 'subtotal' => 15000, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
