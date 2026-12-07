@extends('admin.layouts.app')

@section('title', 'Панель управления')

@section('content')
    <div class="kt-hero">
        <div class="kt-live">ONLINE</div>
        <h2>Привет, {{ auth('admin')->user()->name }}</h2>
        <p>Отзывов ждут модерации: <b class="text-white">{{ $stats['pending'] }}</b></p>
    </div>

    <div class="row">
        @foreach ([
            ['films', 'bg-info', 'fa-film', 'Фильмов', 'admin.films.index'],
            ['categories', 'bg-success', 'fa-tags', 'Жанров', 'admin.categories.index'],
            ['users', 'bg-warning', 'fa-users', 'Пользователей', 'admin.users.index'],
            ['pending', 'bg-danger', 'fa-comments', 'На модерации', 'admin.reviews.index'],
        ] as [$key, $color, $icon, $label, $route])
            <div class="col-lg-3 col-6">
                <a href="{{ route($route) }}" class="small-box {{ $color }} d-block">
                    <div class="inner">
                        <h3>{{ $stats[$key] }}</h3>
                        <p>{{ $label }}</p>
                    </div>
                    <div class="icon"><i class="fas {{ $icon }}"></i></div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        {{-- Таблица лидеров — топ фильмов по средней оценке --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title"><i class="fas fa-trophy mr-2" style="color:var(--kt-yellow)"></i>Топ фильмов</h3>
                    <a href="{{ route('admin.ratings.index') }}" class="ml-auto small">все оценки →</a>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                        <tr><th style="width:60px">#</th><th>Фильм</th><th style="width:180px">Рейтинг</th><th class="text-right">Оценок</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($topFilms as $film)
                            <tr>
                                <td><span class="kt-rank kt-rank-{{ $loop->iteration }}">{{ $loop->iteration }}</span></td>
                                <td>
                                    <a href="{{ route('admin.films.show', $film) }}" class="text-white font-weight-bold">{{ $film->name }}</a>
                                    <div class="small text-muted">{{ $film->country?->name ?? '—' }} · {{ $film->year_of_issue }}</div>
                                </td>
                                <td>
                                    <span class="kt-elo">{{ number_format($film->ratings_avg_grade, 2) }}</span>
                                    <span class="text-muted small">/ 5</span>
                                    <div class="kt-bar"><span style="width: {{ $film->ratings_avg_grade / 5 * 100 }}%"></span></div>
                                </td>
                                <td class="text-right">{{ $film->ratings_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Оценок пока нет</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Лента последних отзывов --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title"><i class="fas fa-bolt mr-2" style="color:var(--kt-accent)"></i>Свежие отзывы</h3>
                    <a href="{{ route('admin.reviews.index') }}" class="ml-auto small">все →</a>
                </div>
                <ul class="kt-feed">
                    @forelse ($latestReviews as $review)
                        <li>
                            <span class="kt-avatar">{{ mb_strtoupper(mb_substr($review->user?->fio ?? '?', 0, 1)) }}</span>
                            <div class="flex-grow-1" style="min-width:0">
                                <div class="d-flex justify-content-between">
                                    <b>{{ $review->user?->fio ?? 'Удалённый пользователь' }}</b>
                                    @if ($review->is_approved)
                                        <span class="badge badge-success">одобрен</span>
                                    @else
                                        <span class="badge badge-warning">ждёт</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $review->film?->name ?? 'Фильм удалён' }} · {{ $review->created_at?->format('d.m.Y H:i') }}</div>
                                <div class="kt-msg">{{ \Illuminate\Support\Str::limit($review->message, 90) }}</div>
                            </div>
                        </li>
                    @empty
                        <li class="text-muted justify-content-center">Отзывов пока нет</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
