<?php

use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->gender = Gender::create(['name' => 'Мужской']);
    $this->signup = [
        'fio' => 'Ivanov Ivan',
        'email' => 'ivanov@ivan.kz',
        'password' => 'asdf1234',
        'birthday' => '2006-04-15',
        'gender_id' => $this->gender->id,
    ];
});

test('POST /auth/signup: создаёт пользователя и выдаёт токен', function () {
    $response = $this->postJson('/api/v1/auth/signup', $this->signup)
        ->assertCreated()
        ->assertJsonStructure(['status', 'token', 'id', 'fio'])
        ->assertJson(['status' => 'success', 'fio' => 'Ivanov Ivan']);

    $user = User::find($response->json('id'));
    expect($user->email)->toBe('ivanov@ivan.kz')
        ->and(Hash::check('asdf1234', $user->password))->toBeTrue();   // пароль хранится хешем

    // выданный токен рабочий
    $this->withToken($response->json('token'))->getJson("/api/v1/users/{$user->id}")->assertOk();
});

test('POST /auth/signup: валидация', function () {
    $this->postJson('/api/v1/auth/signup', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);

    $this->postJson('/api/v1/auth/signup', [
        'fio' => 'I', 'email' => 'not-email', 'password' => '123', 'birthday' => 'вчера', 'gender_id' => 99,
    ])->assertStatus(422)->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
});

test('POST /auth/signup: email должен быть уникальным', function () {
    $this->postJson('/api/v1/auth/signup', $this->signup)->assertCreated();
    $this->postJson('/api/v1/auth/signup', $this->signup)->assertStatus(422)->assertJsonValidationErrors('email');
});

test('POST /auth/signin: верный пароль', function () {
    $user = User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

    $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])
        ->assertOk()
        ->assertJson(['status' => 'success', 'id' => $user->id, 'fio' => $user->fio])
        ->assertJsonStructure(['token']);
});

test('POST /auth/signin: неверный пароль или email — 401', function () {
    User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

    foreach ([['ivanov@ivan.kz', 'wrong-pass'], ['nobody@ivan.kz', 'asdf1234']] as [$email, $password]) {
        $this->postJson('/api/v1/auth/signin', compact('email', 'password'))
            ->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }
});

test('POST /auth/signin: валидация', function () {
    $this->postJson('/api/v1/auth/signin', ['email' => 'x', 'password' => '1'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'password']);
});

test('POST /auth/signin: удалённый пользователь войти не может', function () {
    $user = User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);
    $user->delete();

    $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])->assertUnauthorized();
});

test('POST /auth/signout: удаляет только текущий токен', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;
    $user->createToken('other');

    $this->withToken($token)->postJson('/api/v1/auth/signout')->assertOk()->assertExactJson(['status' => 'success']);

    expect($user->tokens()->count())->toBe(1);
    $this->app['auth']->forgetGuards();   // сбрасываем кеш гарда между запросами в одном тесте
    $this->withToken($token)->getJson("/api/v1/users/{$user->id}")->assertUnauthorized();
});

test('закрытые эндпоинты без токена — 401', function () {
    $this->postJson('/api/v1/auth/signout')->assertUnauthorized();
    $this->putJson('/api/v1/users')->assertUnauthorized();
    $this->deleteJson('/api/v1/users')->assertUnauthorized();
    $this->getJson('/api/v1/users/1/reviews')->assertUnauthorized();
    $this->withToken('fake-token')->getJson('/api/v1/users/1/ratings')->assertUnauthorized();
});
