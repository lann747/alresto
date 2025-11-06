<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'cat_name' => 'Makanan',
                'description' => 'Kategori Makanan.',
            ],
            [
                'cat_name' => 'Minuman',
                'description' => 'Kategori Minuman.',
            ]
        ];

        \Illuminate\Support\Facades\DB::table('categories')->insert($categories);
    }
}