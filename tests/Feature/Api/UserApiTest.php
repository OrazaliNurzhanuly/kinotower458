<?php

use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->male = Gender::create(['name' => 'Мужской']);
    $this->female = Gender::create(['name' => 'Женский']);
    $this->user = User::factory()->create([
        'fio' => 'Ivanov Ivan', 'email' => 'ivanov@ivan.kz', 'birthday' => '2006-04-15', 'gender_id' => $this->male->id,
    ]);
    $this->token = $this->user->createToken('api')->plainTextToken;
    $this->film = Film::factory()->create(['name' => 'Black Mirror']);
});

// ---------- Личные данные ----------

test('GET /users/{id}', function () {
    Review::factory()->count(2)->create(['user_id' => $this->user->id]);
    Rating::factory()->create(['user_id' => $this->user->id]);

    $this->withToken($this->token)->getJson("/api/v1/users/{$this->user->id}")
        ->assertOk()
        ->assertExactJson([
            'id' => $this->user->id,
            'fio' => 'Ivanov Ivan',
            'email' => 'ivanov@ivan.kz',
            'birthday' => '2006-04-15',
            'gender' => ['id' => $this->male->id, 'name' => 'Мужской'],
            'reviewCount' => 2,
            'ratingCount' => 1,
        ]);
});

test('GET /users/{id}: несуществующий — 404, чужой — 403', function () {
    $other = User::factory()->create();

    $this->withToken($this->token)->getJson('/api/v1/users/999')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
    $this->withToken($this->token)->getJson("/api/v1/users/{$other->id}")->assertForbidden();
});

test('PUT /users: обновляет свои данные', function () {
    $this->withToken($this->token)->putJson('/api/v1/users', [
        'fio' => 'Petrova Anna', 'email' => 'anna@mail.kz', 'birthday' => '2005-01-02', 'gender_id' => $this->female->id,
    ])->assertOk()->assertExactJson(['status' => 'success']);

    $this->user->refresh();
    expect($this->user->fio)->toBe('Petrova Anna')
        ->and($this->user->email)->toBe('anna@mail.kz')
        ->and($this->user->birthday->format('Y-m-d'))->toBe('2005-01-02')
        ->and($this->user->gender_id)->toBe($this->female->id);
});

test('PUT /users: валидация и уникальность email', function () {
    User::factory()->create(['email' => 'taken@mail.kz']);

    $this->withToken($this->token)->putJson('/api/v1/users', [
        'fio' => 'I', 'email' => 'taken@mail.kz', 'birthday' => 'нет', 'gender_id' => 99,
    ])->assertStatus(422)->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);

    // свой же email оставить можно
    $this->withToken($this->token)->putJson('/api/v1/users', [
        'fio' => 'Ivanov Ivan', 'email' => 'ivanov@ivan.kz', 'birthday' => '2006-04-15', 'gender_id' => $this->male->id,
    ])->assertOk();
});

test('DELETE /users: мягко удаляет аккаунт и отзывает токены', function () {
    $this->withToken($this->token)->deleteJson('/api/v1/users')->assertNoContent();

    $this->assertSoftDeleted($this->user);
    expect($this->user->tokens()->count())->toBe(0);
});

// ---------- Отзывы ----------

test('POST /users/{id}/reviews: новый отзыв на модерации', function () {
    $response = $this->withToken($this->token)->postJson("/api/v1/users/{$this->user->id}/reviews", [
        'film_id' => $this->film->id, 'message' => 'Very Good!',
    ])->assertCreated()
        ->assertJsonPath('film', ['id' => $this->film->id, 'name' => 'Black Mirror'])
        ->assertJsonPath('message', 'Very Good!')
        ->assertJsonPath('is_approved', 0)
        ->assertJsonStructure(['id', 'created_at']);

    $this->assertDatabaseHas('reviews', ['id' => $response->json('id'), 'user_id' => $this->user->id, 'is_approved' => false]);
});

test('POST /users/{id}/reviews: валидация, чужой и несуществующий пользователь', function () {
    $url = "/api/v1/users/{$this->user->id}/reviews";

    $this->withToken($this->token)->postJson($url, ['film_id' => 999, 'message' => 'abc'])
        ->assertStatus(422)->assertJsonValidationErrors(['film_id', 'message']);

    $this->withToken($this->token)->postJson($url, ['film_id' => $this->film->id, 'message' => str_repeat('a', 1025)])
        ->assertStatus(422)->assertJsonValidationErrors('message');

    $other = User::factory()->create();
    $this->withToken($this->token)->postJson("/api/v1/users/{$other->id}/reviews", ['film_id' => $this->film->id, 'message' => 'Чужой отзыв'])
        ->assertForbidden();

    $this->withToken($this->token)->postJson('/api/v1/users/999/reviews', ['film_id' => $this->film->id, 'message' => 'Very Good!'])
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

test('GET /users/{id}/reviews', function () {
    $review = Review::factory()->create(['user_id' => $this->user->id, 'film_id' => $this->film->id, 'is_approved' => true]);
    Review::factory()->create();   // чужой отзыв в список не попадает

    $this->withToken($this->token)->getJson("/api/v1/users/{$this->user->id}/reviews")
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.id', $review->id)
        ->assertJsonPath('reviews.0.film.name', 'Black Mirror')
        ->assertJsonPath('reviews.0.is_approved', 1);

    $this->withToken($this->token)->getJson('/api/v1/users/999/reviews')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

test('DELETE /users/{id}/reviews/{id}', function () {
    $review = Review::factory()->create(['user_id' => $this->user->id]);
    $foreign = Review::factory()->create();
    $base = "/api/v1/users/{$this->user->id}/reviews";

    $this->withToken($this->token)->deleteJson("$base/{$review->id}")->assertNoContent();
    $this->assertSoftDeleted($review);

    // чужой и несуществующий отзыв — «не найден»
    $this->withToken($this->token)->deleteJson("$base/{$foreign->id}")
        ->assertNotFound()->assertExactJson(['message' => 'Review not found']);
    $this->withToken($this->token)->deleteJson("$base/999")->assertNotFound();
    $this->assertNotSoftDeleted($foreign);

    $this->withToken($this->token)->deleteJson("/api/v1/users/999/reviews/{$review->id}")
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

// ---------- Оценки ----------

test('POST /users/{id}/ratings', function () {
    $url = "/api/v1/users/{$this->user->id}/ratings";

    $this->withToken($this->token)->postJson($url, ['film_id' => $this->film->id, 'ball' => 5])
        ->assertCreated()
        ->assertJsonPath('film', ['id' => $this->film->id, 'name' => 'Black Mirror'])
        ->assertJsonPath('score', 5)
        ->assertJsonStructure(['id', 'created_at']);

    // повторная оценка того же фильма — 401 по спецификации
    $this->withToken($this->token)->postJson($url, ['film_id' => $this->film->id, 'ball' => 3])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);

    expect(Rating::where('user_id', $this->user->id)->count())->toBe(1);
});

test('POST /users/{id}/ratings: валидация и чужой пользователь', function () {
    $this->withToken($this->token)->postJson("/api/v1/users/{$this->user->id}/ratings", ['film_id' => 999, 'ball' => 6])
        ->assertStatus(422)->assertJsonValidationErrors(['film_id', 'ball']);

    $this->withToken($this->token)->postJson("/api/v1/users/{$this->user->id}/ratings", ['film_id' => $this->film->id, 'ball' => 0])
        ->assertStatus(422)->assertJsonValidationErrors('ball');

    $other = User::factory()->create();
    $this->withToken($this->token)->postJson("/api/v1/users/{$other->id}/ratings", ['film_id' => $this->film->id, 'ball' => 5])
        ->assertForbidden();
});

test('GET /users/{id}/ratings', function () {
    $rating = Rating::factory()->create(['user_id' => $this->user->id, 'film_id' => $this->film->id, 'grade' => 4]);
    Rating::factory()->create();

    $this->withToken($this->token)->getJson("/api/v1/users/{$this->user->id}/ratings")
        ->assertOk()
        ->assertJsonCount(1, 'ratings')
        ->assertJsonPath('ratings.0.id', $rating->id)
        ->assertJsonPath('ratings.0.score', 4)
        ->assertJsonPath('ratings.0.film.name', 'Black Mirror');

    $this->withToken($this->token)->getJson('/api/v1/users/999/ratings')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

test('DELETE /users/{id}/ratings/{id}', function () {
    $rating = Rating::factory()->create(['user_id' => $this->user->id]);
    $foreign = Rating::factory()->create();
    $base = "/api/v1/users/{$this->user->id}/ratings";

    $this->withToken($this->token)->deleteJson("$base/{$rating->id}")->assertNoContent();
    expect(Rating::find($rating->id))->toBeNull();

    $this->withToken($this->token)->deleteJson("$base/{$foreign->id}")
        ->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
    expect(Rating::find($foreign->id))->not->toBeNull();

    $this->withToken($this->token)->deleteJson("/api/v1/users/999/ratings/{$rating->id}")
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});
