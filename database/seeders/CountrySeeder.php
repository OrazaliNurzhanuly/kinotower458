<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = ['Казахстан', 'Россия', 'США', 'Великобритания', 'Франция', 'Япония', 'Южная Корея'];

        foreach ($countries as $name) {
            Country::firstOrCreate(['name' => $name]);
        }

        // Плюс случайные страны через фабрику
        Country::factory(5)->create();
    }
}
