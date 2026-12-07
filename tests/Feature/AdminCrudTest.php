<?php

use App\Models\Admin;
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
    $this->actingAs(Admin::factory()->create(), 'admin');
});

test('все страницы админки открываются', function () {
    $film = Film::factory()->create();
    Review::factory()->create(['film_id' => $film->id]);
    Rating::factory()->create(['film_id' => $film->id]);

    foreach ([
        '/admin', '/admin/countries', '/admin/countries/create', '/admin/categories', '/admin/categories/create',
        '/admin/films', '/admin/films/create', "/admin/films/{$film->id}", "/admin/films/{$film->id}/edit",
        "/admin/films/{$film->id}/categories", "/admin/films/{$film->id}/categories/create",
        '/admin/users', '/admin/users?status=deleted', '/admin/reviews', "/admin/reviews?film_id={$film->id}",
        '/admin/ratings', "/admin/ratings?film_id={$film->id}",
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('гость не попадает в CRUD', function () {
    auth('admin')->logout();
    $this->get('/admin/films')->assertRedirect('/admin/login');
});

test('CRUD стран', function () {
    $this->post('/admin/countries', ['name' => 'Германия'])->assertRedirect('/admin/countries');
    $country = Country::where('name', 'Германия')->firstOrFail();

    $this->post('/admin/countries', ['name' => 'Германия'])->assertSessionHasErrors('name'); // дубль

    $this->put("/admin/countries/{$country->id}", ['name' => 'ФРГ'])->assertRedirect('/admin/countries');
    expect($country->fresh()->name)->toBe('ФРГ');

    $this->delete("/admin/countries/{$country->id}")->assertRedirect('/admin/countries');
    expect(Country::find($country->id))->toBeNull();
});

test('CRUD жанров с мягким удалением', function () {
    $this->post('/admin/categories', ['name' => 'Вестерн'])->assertRedirect('/admin/categories');
    $parent = Category::where('name', 'Вестерн')->firstOrFail();

    $this->post('/admin/categories', ['name' => 'Спагетти-вестерн', 'parent_id' => $parent->id]);
    $child = Category::where('name', 'Спагетти-вестерн')->firstOrFail();
    expect($child->parent_id)->toBe($parent->id);

    // жанр не может быть родителем сам себе
    $this->put("/admin/categories/{$parent->id}", ['name' => 'Вестерн', 'parent_id' => $parent->id])
        ->assertSessionHasErrors('parent_id');

    $this->delete("/admin/categories/{$parent->id}");
    $this->assertSoftDeleted($parent);
    expect($child->fresh()->parent_id)->toBeNull();
});

test('CRUD фильмов и фильтрация', function () {
    $kz = Country::create(['name' => 'Казахстан']);
    $us = Country::create(['name' => 'США']);
    $drama = Category::create(['name' => 'Драма']);

    $data = [
        'name' => 'Кочевник', 'country_id' => $kz->id, 'duration' => 112, 'year_of_issue' => 2005,
        'age' => 12, 'link_video' => 'https://example.com/v', 'link_img' => '', 'link_kinopoisk' => '',
    ];
    $this->post('/admin/films', $data)->assertRedirect();
    $film = Film::where('name', 'Кочевник')->firstOrFail();
    $film->categories()->attach($drama);

    Film::factory()->create(['name' => 'Чужой фильм', 'country_id' => $us->id]);

    $this->get("/admin/films?country_id={$kz->id}")->assertSee('Кочевник')->assertDontSee('Чужой фильм');
    $this->get("/admin/films?category_id={$drama->id}")->assertSee('Кочевник')->assertDontSee('Чужой фильм');

    $this->post('/admin/films', [...$data, 'age' => 7, 'link_video' => 'javascript:alert(1)'])
        ->assertSessionHasErrors(['age', 'link_video']);

    $this->put("/admin/films/{$film->id}", [...$data, 'duration' => 120])->assertRedirect("/admin/films/{$film->id}");
    expect($film->fresh()->duration)->toBe(120);

    $this->delete("/admin/films/{$film->id}")->assertRedirect('/admin/films');
    $this->assertSoftDeleted($film);
});

test('жанры фильма: добавление и удаление связи', function () {
    $film = Film::factory()->create();
    $genre = Category::create(['name' => 'Ужасы']);

    $this->post("/admin/films/{$film->id}/categories", ['category_id' => $genre->id])
        ->assertRedirect("/admin/films/{$film->id}/categories");
    expect($film->categories()->count())->toBe(1);

    // повторно тот же жанр добавить нельзя
    $this->post("/admin/films/{$film->id}/categories", ['category_id' => $genre->id])
        ->assertSessionHasErrors('category_id');

    $this->delete("/admin/films/{$film->id}/categories/{$genre->id}");
    expect($film->categories()->count())->toBe(0);
    expect(Category::find($genre->id))->not->toBeNull(); // сам жанр остался
});

test('пользователи: удаление и восстановление', function () {
    $user = User::factory()->create();

    $this->delete("/admin/users/{$user->id}")->assertRedirect();
    $this->assertSoftDeleted($user);
    $this->get('/admin/users?status=deleted')->assertSee($user->email);

    $this->patch("/admin/users/{$user->id}/restore")->assertRedirect();
    $this->assertNotSoftDeleted($user);
});

test('отзывы: одобрение и удаление', function () {
    $review = Review::factory()->create(['is_approved' => false]);

    $this->patch("/admin/reviews/{$review->id}/approved")->assertRedirect();
    expect($review->fresh()->is_approved)->toBeTrue();

    $this->delete("/admin/reviews/{$review->id}")->assertRedirect();
    $this->assertSoftDeleted($review);
});

test('оценки: список фильма и удаление', function () {
    $film = Film::factory()->create(['name' => 'Фильм А']);
    $rating = Rating::factory()->create(['film_id' => $film->id, 'grade' => 5]);
    Rating::factory()->create(['grade' => 1]);

    $this->get("/admin/ratings?film_id={$film->id}")->assertOk()->assertSee('Оценки фильма «Фильм А»', false);

    $this->delete("/admin/ratings/{$rating->id}")->assertRedirect();
    expect(Rating::find($rating->id))->toBeNull();
});
