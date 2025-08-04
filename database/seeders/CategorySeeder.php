<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan',
                'description' => 'Produk makanan dan cemilan',
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Berbagai jenis minuman',
                'is_active' => true,
            ],
            [
                'name' => 'Elektronik',
                'description' => 'Perangkat elektronik dan aksesoris',
                'is_active' => true,
            ],
            [
                'name' => 'Pakaian',
                'description' => 'Pakaian dan fashion',
                'is_active' => true,
            ],
            [
                'name' => 'Kebutuhan Rumah',
                'description' => 'Kebutuhan sehari-hari rumah tangga',
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Produk kesehatan dan vitamin',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
