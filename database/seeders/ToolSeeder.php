<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fotografiCat = Category::where('name', 'Fotografi')->first();
        $akseorisCat = Category::where('name', 'Aksesoris')->first();
        $audioCat = Category::where('name', 'Audio')->first();
        $pencahayanCat = Category::where('name', 'Pencahayaan')->first();
        $proyeksiCat = Category::where('name', 'Proyeksi')->first();

        Tool::create([
            'code' => 'ALT001',
            'name' => 'Kamera DSLR',
            'category_id' => $fotografiCat?->id,
            'stock' => 3,
            'condition' => 'Baik',
            'description' => 'Kamera DSLR profesional dengan lensa 18-55mm',
        ]);

        Tool::create([
            'code' => 'ALT002',
            'name' => 'Tripod Profesional',
            'category_id' => $akseorisCat?->id,
            'stock' => 5,
            'condition' => 'Baik',
            'description' => 'Tripod stabil untuk fotografi dan videografi',
        ]);

        Tool::create([
            'code' => 'ALT003',
            'name' => 'Microphone Wireless',
            'category_id' => $audioCat?->id,
            'stock' => 2,
            'condition' => 'Rusak',
            'description' => 'Microphone wireless untuk presentasi',
        ]);

        Tool::create([
            'code' => 'ALT004',
            'name' => 'Lighting Kit',
            'category_id' => $pencahayanCat?->id,
            'stock' => 4,
            'condition' => 'Baik',
            'description' => 'Set lengkap lighting untuk studio fotografi',
        ]);

        Tool::create([
            'code' => 'ALT005',
            'name' => 'Projector 4K',
            'category_id' => $proyeksiCat?->id,
            'stock' => 1,
            'condition' => 'Diperbaiki',
            'description' => 'Proyektor resolusi 4K untuk presentasi besar',
        ]);
    }
}

