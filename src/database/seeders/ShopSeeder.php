<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('shop')->insert([
            ['article' => '0001', 'dealer' => 'B', 'price' => 3.99],
            ['article' => '0002', 'dealer' => 'A', 'price' => 10.99],
            ['article' => '0003', 'dealer' => 'C', 'price' => 1.69],
            ['article' => '0004', 'dealer' => 'D', 'price' => 19.95],
            ['article' => '0005', 'dealer' => 'E', 'price' => 21.05],
            ['article' => '0001', 'dealer' => 'A', 'price' => 3.32],
            ['article' => '0002', 'dealer' => 'D', 'price' => 10.99],
        ]);
    }
}