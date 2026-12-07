<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Боевик'      => ['Супергеройский'],
            'Комедия'     => ['Романтическая комедия'],
            'Драма'       => [],
            'Ужасы'       => [],
            'Фантастика'  => ['Киберпанк'],
            'Мультфильм'  => ['Аниме'],
        ];

        foreach ($tree as $parentName => $children) {
            $parent = Category::firstOrCreate(['name' => $parentName]);

            foreach ($children as $childName) {
                Category::firstOrCreate(['name' => $childName, 'parent_id' => $parent->id]);
            }
        }

        Category::factory(3)->create();
    }
}
