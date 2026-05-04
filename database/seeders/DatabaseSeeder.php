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
            ['item_name' => 'Biji Kopi Arabica', 'unit' => 'Gram', 'qty' => 5000, 'threshold' => 1000, 'created_at' => $now, 'updated_at' => $now], // ID 1
            ['item_name' => 'Susu UHT', 'unit' => 'ml', 'qty' => 10000, 'threshold' => 2000, 'created_at' => $now, 'updated_at' => $now], // ID 2
            ['item_name' => 'Cup Plastik', 'unit' => 'Pcs', 'qty' => 500, 'threshold' => 50, 'created_at' => $now, 'updated_at' => $now], // ID 3
        ]);

        // 4. Data Inventory Batches (Stok masuk pertama - FIFO)
        DB::table('inventory_batches')->insert([
            ['inventory_id' => 1, 'qty' => 5000, 'remaining_qty' => 5000, 'price' => 150000, 'expiration_date' => '2026-12-31', 'created_at' => $now, 'updated_at' => $now],
            ['inventory_id' => 2, 'qty' => 10000, 'remaining_qty' => 10000, 'price' => 180000, 'expiration_date' => '2026-06-30', 'created_at' => $now, 'updated_at' => $now],
            ['inventory_id' => 3, 'qty' => 500, 'remaining_qty' => 500, 'price' => 50000, 'expiration_date' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Data Dummy Transaksi (Biar frontend React/Tailwind-nya nanti langsung kelihatan ada data)
        DB::table('orders')->insert([
            ['order_code' => 'INV001', 'table_number' => 'A1', 'status' => 'paid', 'total_price' => 37000, 'payment_method' => 'qris', 'created_by' => 2, 'created_at' => $now, 'updated_at' => $now]
        ]);

        DB::table('order_items')->insert([
            ['order_id' => 1, 'menu_id' => 1, 'qty' => 1, 'price' => 22000, 'subtotal' => 22000, 'created_at' => $now, 'updated_at' => $now],
            ['order_id' => 1, 'menu_id' => 4, 'qty' => 1, 'price' => 15000, 'subtotal' => 15000, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
