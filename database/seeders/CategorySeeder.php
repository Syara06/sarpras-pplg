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
        Category::create(['name' => 'Fotografi']);
        Category::create(['name' => 'Aksesoris']);
        Category::create(['name' => 'Audio']);
        Category::create(['name' => 'Pencahayaan']);
        Category::create(['name' => 'Proyeksi']);
    }
}
