# Kinotower — админка (Laravel 12)

Админ-панель онлайн-кинотеатра Kinotower: БД, модели, layout на AdminLTE 3, аутентификация админов через отдельный гард `admin`.

## Запуск

```bash
composer install            # если нет папки vendor
cp .env.example .env
php artisan key:generate
```

В `.env` настройте MySQL (Open Server):

```
DB_CONNECTION=mysql
DB_HOST=mysql-8.4
DB_PORT=3306
DB_DATABASE=kinotower
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan serve
```

Админка: http://127.0.0.1:8000/admin/ — админ по умолчанию `admin@kinotower.test` / `admin123` (из `AdminSeeder`).

## Что сделано

- **Миграции:** `genders`, `users` (+ `fio`, `birthday`, `gender_id`, soft delete), `categories` (иерархия через `parent_id`), `countries`, `films`, `categories_films`, `reviews`, `ratings`, `admins`.
- **Сиды и фабрики:** `genders`, `categories`, `countries`, `admins`.
- **Модели и связи:** `Gender`, `User`, `Category`, `Country`, `Film`, `Review`, `Rating`, `Admin`; `SoftDeletes` у `User`, `Category`, `Film`, `Review`.
- **Аутентификация:** гард и провайдер `admin` в `config/auth.php`, `RouteServiceProvider` → `routes/admin.php`, группа middleware `admin` в `bootstrap/app.php`, `Admin\AuthController` (`index`, `login`, `logout`).
- **Шаблоны:** `resources/views/admin/layouts/app.blade.php`, `admin/auth/login.blade.php`, `admin/dashboard.blade.php`.
- **Тесты:** `php artisan test` (вход, выход, неверный пароль, все CRUD-операции).

## REST API (`/api/v1`)

Токены — Laravel Sanctum, заголовок `Authorization: Bearer <token>`. Ошибки всегда в JSON.

| Метод | URL | Доступ |
|---|---|---|
| GET | `/films` (page, size, sortBy=name\|year\|rating, sortDir, category, country, search) | открыт |
| GET | `/films/{id}`, `/films/{id}/reviews` | открыт |
| GET | `/categories`, `/countries`, `/genders` | открыт |
| POST | `/auth/signup`, `/auth/signin` | открыт |
| POST | `/auth/signout` | токен |
| GET | `/users/{id}` | токен, только свой |
| PUT / DELETE | `/users` | токен |
| GET / POST | `/users/{user-id}/reviews`, `/users/{user-id}/ratings` | токен, только свой |
| DELETE | `/users/{user-id}/reviews/{id}`, `/users/{user-id}/ratings/{id}` | токен, только свой |

Код: `routes/api.php`, `app/Http/Controllers/Api/`, `app/Http/Resources/`. Тесты: `tests/Feature/Api/`.
В базе оценка хранится в поле `grade`; в API она принимается как `ball` и отдаётся как `score` — по спецификации.

## CRUD админки

Демо-данные (14 фильмов, пользователи, отзывы, оценки): `php artisan db:seed --class=DemoSeeder`.

| Раздел | Контроллер | Маршруты |
|---|---|---|
| Страны | `Admin\CountryController` | `Route::resource('countries')->except(['show'])` |
| Жанры | `Admin\CategoryController` | `Route::resource('categories')->except(['show'])` |
| Фильмы (фильтр по стране/жанру, пагинация) | `Admin\FilmController` | `Route::resource('films')` |
| Жанры фильма | `Admin\CategoryFilmController` | `Route::resource('films.categories')->only([...])` |
| Пользователи (удаление, восстановление) | `Admin\UserController` | `users` index/destroy + `users/{user}/restore` |
| Отзывы (все / фильма, одобрение) | `Admin\ReviewFilmController` | `reviews`, `reviews/{review}/approved` |
| Оценки (все / фильма) | `Admin\RatingFilmController` | `ratings`, `ratings/{rating}` |
