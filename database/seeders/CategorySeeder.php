<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Obat',
            'Suplemen',
            'Nutrisi',
            'Herbal'
        ];

        $icons = [
            'public/assets/icon/medicine-solid-icon.svg',
            'public/assets/icon/medicine-bottle-regular-icon.svg',
            'public/assets/icon/medicine-syrup-regular-icon.svg',
            'public/assets/icon/tradisional-medicine-regular-icon.svg',
        ];

        foreach ($categories as $index => $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'icon' => $icons[$index]
            ]);
        }
    }
}
