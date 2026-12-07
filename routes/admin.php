<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Все маршруты здесь уже с префиксом /admin и группой middleware 'admin' (RouteServiceProvider)

// Только для гостей (не вошедших админов)
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// Только для вошедших админов; имена всех маршрутов начинаются с "admin."
Route::middleware('auth:admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Задание 1. Страны — без show (отдельная страница страны не нужна)
    Route::resource('countries', CountryController::class)->except(['show']);

    // Задание 2. Жанры (категории) — тоже без show
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Задание 3. Фильмы — все 7 экшенов
    Route::resource('films', FilmController::class);

    // Задание 4. Жанры фильма: /admin/films/{film}/categories
    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    // Задание 5. Пользователи: список, удаление (мягкое) и восстановление
    Route::resource('users', UserController::class)->only(['index', 'destroy']);
    Route::patch('users/{user}/restore', [UserController::class, 'restore'])
        ->withTrashed() // разрешаем найти удалённого пользователя по id
        ->name('users.restore');

    // Задание 6. Отзывы: список (все или одного фильма), одобрение, удаление
    Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
    Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

    // Задание 7. Оценки: список (все или одного фильма), удаление
    Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
    Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
});
