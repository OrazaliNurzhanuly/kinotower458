<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Gender::create(['name' => 'Мужской']);
    Gender::create(['name' => 'Женский']);

    $this->kz = Country::create(['name' => 'Казахстан']);
    $this->us = Country::create(['name' => 'США']);
    $this->drama = Category::create(['name' => 'Драма']);
    $this->action = Category::create(['name' => 'Боевик']);

    // Казахстан, драма, 2005 год, оценки 5 и 4 → 4.5
    $this->nomad = Film::factory()->create(['name' => 'Кочевник', 'country_id' => $this->kz->id, 'year_of_issue' => 2005]);
    $this->nomad->categories()->attach($this->drama);
    // США, боевик, 2019 год, оценка 3
    $this->avengers = Film::factory()->create(['name' => 'Avengers', 'country_id' => $this->us->id, 'year_of_issue' => 2019]);
    $this->avengers->categories()->attach($this->action);
    // США, без жанра, 1997 год, без оценок
    $this->brat = Film::factory()->create(['name' => 'Брат', 'country_id' => $this->us->id, 'year_of_issue' => 1997]);

    Rating::factory()->create(['film_id' => $this->nomad->id, 'grade' => 5]);
    Rating::factory()->create(['film_id' => $this->nomad->id, 'grade' => 4]);
    Rating::factory()->create(['film_id' => $this->avengers->id, 'grade' => 3]);
});

test('GET /films: структура ответа и значения по умолчанию', function () {
    Review::factory()->create(['film_id' => $this->nomad->id, 'is_approved' => true]);
    Review::factory()->create(['film_id' => $this->nomad->id, 'is_approved' => false]);

    $response = $this->getJson('/api/v1/films')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertJsonPath('page', 1)
        ->assertJsonPath('size', 3)
        ->assertJsonPath('total', 3)
        ->assertJsonStructure(['page', 'size', 'total', 'films' => [[
            'id', 'name', 'duration', 'year_of_issue', 'age', 'link_img', 'link_kinopoisk', 'link_video',
            'created_at', 'country' => ['id', 'name'], 'categories', 'ratingAvg', 'reviewCount',
        ]]]);

    // по умолчанию сортировка по названию по возрастанию
    expect(array_column($response->json('films'), 'name'))->toBe(['Avengers', 'Брат', 'Кочевник']);

    $nomad = collect($response->json('films'))->firstWhere('name', 'Кочевник');
    expect($nomad['ratingAvg'])->toEqual(4.5)
        ->and($nomad['reviewCount'])->toBe(1)                 // только одобренные
        ->and($nomad['categories'])->toBe([['id' => $this->drama->id, 'name' => 'Драма']])
        ->and($nomad['created_at'])->toMatch('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d\.\d{3}Z$/');
});

test('GET /films: пагинация', function () {
    $this->getJson('/api/v1/films?page=2&size=2')
        ->assertOk()
        ->assertJsonPath('page', 2)
        ->assertJsonPath('size', 1)                           // на последней странице один фильм
        ->assertJsonPath('total', 3)
        ->assertJsonPath('films.0.name', 'Кочевник');
});

test('GET /films: сортировка по году и рейтингу', function () {
    $byYear = $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')->assertOk()->json('films');
    expect(array_column($byYear, 'name'))->toBe(['Avengers', 'Кочевник', 'Брат']);

    $byRating = $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')->assertOk()->json('films');
    expect(array_column($byRating, 'name'))->toBe(['Кочевник', 'Avengers', 'Брат']);
});

test('GET /films: фильтры по жанру, стране и поиск', function () {
    $this->getJson("/api/v1/films?category={$this->drama->id}")
        ->assertJsonPath('total', 1)->assertJsonPath('films.0.name', 'Кочевник');

    $this->getJson("/api/v1/films?country={$this->us->id}")
        ->assertJsonPath('total', 2);

    $this->getJson('/api/v1/films?search=Бра')
        ->assertJsonPath('total', 1)->assertJsonPath('films.0.name', 'Брат');

    // 0 — значит без фильтра
    $this->getJson('/api/v1/films?category=0&country=0')->assertJsonPath('total', 3);
});

test('GET /films: неверные параметры — 422', function () {
    $this->getJson('/api/v1/films?size=0&sortBy=duration&sortDir=up&page=0')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['size', 'sortBy', 'sortDir', 'page']);
});

test('GET /films/{id}', function () {
    $this->getJson("/api/v1/films/{$this->nomad->id}")
        ->assertOk()
        ->assertJsonPath('id', $this->nomad->id)
        ->assertJsonPath('name', 'Кочевник')
        ->assertJsonPath('country.name', 'Казахстан')
        ->assertJsonPath('ratingAvg', 4.5)
        ->assertJsonMissingPath('data');                       // без обёртки data

    $this->getJson('/api/v1/films/999')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
});

test('GET /films/{id}: удалённый фильм не найден', function () {
    $this->brat->delete();
    $this->getJson("/api/v1/films/{$this->brat->id}")->assertNotFound()->assertJson(['message' => 'Film not found']);
});

test('GET /films/{id}/reviews: только одобренные', function () {
    $user = User::factory()->create(['fio' => 'Иванов Иван']);
    $ok = Review::factory()->create(['film_id' => $this->nomad->id, 'user_id' => $user->id, 'message' => 'Отлично', 'is_approved' => true]);
    Review::factory()->create(['film_id' => $this->nomad->id, 'is_approved' => false]);

    $this->getJson("/api/v1/films/{$this->nomad->id}/reviews")
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.id', $ok->id)
        ->assertJsonPath('reviews.0.user', ['id' => $user->id, 'fio' => 'Иванов Иван'])
        ->assertJsonPath('reviews.0.message', 'Отлично');

    $this->getJson('/api/v1/films/999/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
});

test('GET /categories: родитель и число фильмов', function () {
    $western = Category::create(['name' => 'Вестерн', 'parent_id' => $this->action->id]);

    $categories = collect($this->getJson('/api/v1/categories')->assertOk()->json('categories'));

    expect($categories->firstWhere('id', $this->drama->id))
        ->toBe(['id' => $this->drama->id, 'name' => 'Драма', 'parentCategory' => null, 'filmCount' => 1]);
    expect($categories->firstWhere('id', $western->id)['parentCategory'])
        ->toBe(['id' => $this->action->id, 'name' => 'Боевик']);
});

test('GET /countries: число фильмов', function () {
    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonPath('countries', [
            ['id' => $this->kz->id, 'name' => 'Казахстан', 'filmCount' => 1],
            ['id' => $this->us->id, 'name' => 'США', 'filmCount' => 2],
        ]);
});

test('GET /genders', function () {
    $this->getJson('/api/v1/genders')
        ->assertOk()
        ->assertExactJson(['genders' => [['id' => 1, 'name' => 'Мужской'], ['id' => 2, 'name' => 'Женский']]]);
});

test('ошибки API приходят в JSON даже без заголовка Accept', function () {
    $this->get('/api/v1/users/1')->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
});
