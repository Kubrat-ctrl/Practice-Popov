<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        // Жанры - категории, у которых есть родитель
        $genreIds = Category::whereNotNull('parent_id')->pluck('id');

        Film::factory(15)->create()->each(function (Film $film) use ($genreIds) {
            $film->categories()->attach($genreIds->random(min(rand(1, 3), $genreIds->count())));
        });
    }
}
