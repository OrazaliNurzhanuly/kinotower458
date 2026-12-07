<?php

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('гость перенаправляется на форму входа', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk()->assertSee('Вход в панель администратора');
});

test('админ входит с верным паролем и выходит', function () {
    $admin = Admin::factory()->create(['email' => 'a@test.kz', 'password' => 'secret123']);

    $this->post('/admin/login', ['email' => 'a@test.kz', 'password' => 'secret123'])
        ->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin, 'admin');

    $this->get('/admin')->assertOk()->assertSee('Панель управления');

    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->assertGuest('admin');
});

test('неверный пароль не пускает', function () {
    Admin::factory()->create(['email' => 'a@test.kz', 'password' => 'secret123']);

    $this->from('/admin/login')
        ->post('/admin/login', ['email' => 'a@test.kz', 'password' => 'wrong'])
        ->assertRedirect('/admin/login')
        ->assertSessionHasErrors('email');
    $this->assertGuest('admin');
});
