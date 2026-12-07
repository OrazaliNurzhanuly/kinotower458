<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Демо-данные для показа админки: фильмы с жанрами, пользователи, отзывы и оценки.
 * Запуск: php artisan db:seed --class=DemoSeeder
 * (справочники должны быть уже заполнены: php artisan db:seed)
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // [название, страна, длительность, год, возраст, жанры]
        $films = [
            ['Интерстеллар', 'США', 169, 2014, 12, ['Фантастика', 'Драма']],
            ['Начало', 'США', 148, 2010, 12, ['Фантастика', 'Боевик']],
            ['Паразиты', 'Южная Корея', 132, 2019, 18, ['Драма', 'Комедия']],
            ['Унесённые призраками', 'Япония', 125, 2001, 6, ['Мультфильм', 'Аниме']],
            ['Тёмный рыцарь', 'США', 152, 2008, 16, ['Боевик', 'Супергеройский']],
            ['Амели', 'Франция', 122, 2001, 16, ['Комедия', 'Романтическая комедия']],
            ['Бегущий по лезвию 2049', 'США', 164, 2017, 16, ['Фантастика', 'Киберпанк']],
            ['Брат', 'Россия', 100, 1997, 18, ['Драма', 'Боевик']],
            ['Кочевник', 'Казахстан', 112, 2005, 12, ['Драма', 'Боевик']],
            ['Пролетая над гнездом кукушки', 'США', 133, 1975, 16, ['Драма']],
            ['Оно', 'США', 135, 2017, 18, ['Ужасы']],
            ['Мстители: Финал', 'США', 181, 2019, 12, ['Боевик', 'Супергеройский', 'Фантастика']],
            ['Твоё имя', 'Япония', 106, 2016, 12, ['Мультфильм', 'Аниме', 'Драма']],
            ['Шерлок Холмс', 'Великобритания', 128, 2009, 12, ['Боевик', 'Комедия']],
        ];

        foreach ($films as [$name, $countryName, $duration, $year, $age, $genres]) {
            $film = Film::firstOrCreate(['name' => $name], [
                'country_id' => Country::where('name', $countryName)->value('id'),
                'duration' => $duration,
                'year_of_issue' => $year,
                'age' => $age,
                'link_video' => 'https://example.com/video/'.$year.'-'.mb_strlen($name),
            ]);

            $film->categories()->syncWithoutDetaching(
                Category::whereIn('name', $genres)->pluck('id')
            );
        }

        $users = User::factory(15)->create();

        // Для каждого фильма — несколько отзывов и оценок от случайных пользователей
        foreach (Film::all() as $film) {
            foreach ($users->random(rand(2, 5)) as $user) {
                Review::factory()->create(['film_id' => $film->id, 'user_id' => $user->id]);
            }
            // уникальная пара film_id + user_id — один пользователь оценивает фильм один раз
            foreach ($users->random(rand(3, 8)) as $user) {
                Rating::firstOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    ['grade' => rand(2, 5)],
                );
            }
        }

        // Пара удалённых пользователей — чтобы показать восстановление
        $users->take(2)->each->delete();
    }
}
