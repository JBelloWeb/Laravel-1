<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'order_id' => 1,
                'user_id' => 2,
                'status' => 'entregada',
                'total' => 369700,
                'paid_at' => '2026-08-14 10:32:00',
                'created_at' => '2026-08-14 10:30:00',
                'updated_at' => now(),
            ],
            [
                'order_id' => 2,
                'user_id' => 2,
                'status' => 'enviada',
                'total' => 159900,
                'paid_at' => '2026-10-28 18:05:00',
                'created_at' => '2026-10-28 18:01:00',
                'updated_at' => now(),
            ],
            [
                'order_id' => 3,
                'user_id' => 3,
                'status' => 'pagada',
                'total' => 329700,
                'paid_at' => '2026-11-03 09:47:00',
                'created_at' => '2026-11-03 09:44:00',
                'updated_at' => now(),
            ],
            [
                'order_id' => 4,
                'user_id' => 3,
                'status' => 'entregada',
                'total' => 339800,
                'paid_at' => '2026-09-20 11:15:00',
                'created_at' => '2026-09-20 11:12:00',
                'updated_at' => now(),
            ],
            [
                'order_id' => 5,
                'user_id' => 3,
                'status' => 'pagada',
                'total' => 389700,
                'paid_at' => '2026-12-02 16:20:00',
                'created_at' => '2026-12-02 16:18:00',
                'updated_at' => now(),
            ],
            [
                'order_id' => 6,
                'user_id' => 2,
                'status' => 'pendiente',
                'total' => 109900,
                'paid_at' => null,
                'created_at' => '2026-12-10 21:40:00',
                'updated_at' => now(),
            ],
        ]);

        DB::table('order_items')->insert([
            ['order_id' => 1, 'book_id' => 1, 'quantity' => 1, 'unit_price' => 189900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 1, 'book_id' => 7, 'quantity' => 2, 'unit_price' => 89900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 2, 'book_id' => 12, 'quantity' => 1, 'unit_price' => 159900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 3, 'book_id' => 4, 'quantity' => 1, 'unit_price' => 119900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 3, 'book_id' => 5, 'quantity' => 1, 'unit_price' => 99900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 3, 'book_id' => 6, 'quantity' => 1, 'unit_price' => 109900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 4, 'book_id' => 2, 'quantity' => 1, 'unit_price' => 149900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 4, 'book_id' => 1, 'quantity' => 1, 'unit_price' => 189900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 5, 'book_id' => 3, 'quantity' => 3, 'unit_price' => 129900, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 6, 'book_id' => 6, 'quantity' => 1, 'unit_price' => 109900, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
