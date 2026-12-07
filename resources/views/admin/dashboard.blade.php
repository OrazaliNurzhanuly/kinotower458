@extends('admin.layouts.app')

@section('title', 'Панель управления')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\Film::count() }}</h3>
                    <p>Фильмов</p>
                </div>
                <div class="icon"><i class="fas fa-film"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\Category::count() }}</h3>
                    <p>Категорий</p>
                </div>
                <div class="icon"><i class="fas fa-tags"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\User::count() }}</h3>
                    <p>Пользователей</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\Review::where('is_approved', false)->count() }}</h3>
                    <p>Отзывов на модерации</p>
                </div>
                <div class="icon"><i class="fas fa-comments"></i></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            Добро пожаловать, <strong>{{ auth('admin')->user()->name }}</strong>!
        </div>
    </div>
@endsection
