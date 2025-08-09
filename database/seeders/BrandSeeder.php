<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('brands')->insert([
            [
                'brand' => 'Apple',
                'brand_slug' => Str::slug('Apple'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Samsung',
                'brand_slug' => Str::slug('Samsung'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Sony',
                'brand_slug' => Str::slug('Sony'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand' => 'Xiaomi',
                'brand_slug' => Str::slug('Xiaomi'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);


    }
}
