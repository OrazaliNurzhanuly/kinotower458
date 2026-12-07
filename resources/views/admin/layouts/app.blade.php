<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админка') | Kinotower</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/kinotower.css') }}">
    @stack('styles')
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    {{-- Верхняя панель --}}
    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Главная</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-flex align-items-center mr-3">
                <span class="kt-admin-chip">
                    <span class="kt-avatar">{{ mb_strtoupper(mb_substr(auth('admin')->user()->name, 0, 1)) }}</span>
                    {{ auth('admin')->user()->name }}
                </span>
            </li>
            <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- Боковое меню --}}
    <aside class="main-sidebar sidebar-dark-primary">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="kt-logo"><i class="fas fa-play"></i></span>
            <span class="brand-text"><b>Kino</b>tower</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Панель управления</p>
                        </a>
                    </li>
                    <li class="nav-header">КОНТЕНТ</li>
                    @php
                        $menu = [
                            ['admin.films.index', 'admin.films.*', 'fa-film', 'Фильмы'],
                            ['admin.categories.index', 'admin.categories.*', 'fa-tags', 'Жанры'],
                            ['admin.countries.index', 'admin.countries.*', 'fa-globe', 'Страны'],
                        ];
                        $menuUsers = [
                            ['admin.users.index', 'admin.users.*', 'fa-users', 'Пользователи'],
                            ['admin.reviews.index', 'admin.reviews.*', 'fa-comments', 'Отзывы'],
                            ['admin.ratings.index', 'admin.ratings.*', 'fa-star', 'Оценки'],
                        ];
                    @endphp
                    @foreach ($menu as [$route, $pattern, $icon, $label])
                        <li class="nav-item">
                            <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                                <i class="nav-icon fas {{ $icon }}"></i><p>{{ $label }}</p>
                            </a>
                        </li>
                    @endforeach
                    <li class="nav-header">ПОЛЬЗОВАТЕЛИ</li>
                    @foreach ($menuUsers as [$route, $pattern, $icon, $label])
                        <li class="nav-item">
                            <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                                <i class="nav-icon fas {{ $icon }}"></i><p>{{ $label }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    {{-- Контент --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
                <h1 class="m-0">@yield('title', 'Админка')</h1>
                <div>@yield('actions')</div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="icon fas fa-check"></i> {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="icon fas fa-ban"></i> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Kinotower</strong> &copy; {{ date('Y') }}
        <div class="float-right d-none d-sm-inline-block">Laravel {{ app()->version() }}</div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
