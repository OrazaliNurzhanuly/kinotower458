<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Админ по умолчанию: admin@kinotower.test / admin123
     * (учебные данные, смените пароль на реальном сервере).
     */
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@kinotower.test'],
            ['name' => 'Администратор', 'password' => 'admin123'],
        );
    }
}
