<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Türkiye Rotaları',
            'Avrupa Şehirleri',
            'Doğa ve Kamp',
            'Gastronomi',
            'Kültür ve Tarih',
            'Bütçe Dostu Seyahat',
            'Hafta Sonu Kaçamakları',
            'Gezi İpuçları',
        ];

        foreach ($names as $name) {
            if (Category::where('name', $name)->exists()) {
                continue;
            }

            Category::create([
                'name' => $name,
                'slug' => Str::slug($name) ?: 'kategori',
            ]);
        }
    }
}
