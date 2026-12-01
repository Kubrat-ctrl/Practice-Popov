<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $roots = [
            'Фильмы' => ['Боевик', 'Комедия', 'Драма', 'Фантастика', 'Ужасы', 'Триллер', 'Мелодрама'],
            'Сериалы' => ['Детектив', 'Фэнтези', 'Исторический'],
            'Мультфильмы' => [],
        ];

        foreach ($roots as $rootName => $children) {
            $root = Category::factory()->create(['name' => $rootName]);

            foreach ($children as $child) {
                Category::factory()->create(['name' => $child, 'parent_id' => $root->id]);
            }
        }
    }
}
