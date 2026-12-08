@extends('admin.layouts.app')

@section('title', 'Панель управления')

@section('content')
    <div class="kt-marquee">
        <img src="{{ asset('img/popcorn.png') }}" alt="">
        <a href="{{ route('admin.films.index') }}" class="kt-stat"><strong>{{ $stats['films'] }}</strong>фильмов в каталоге</a>
        <a href="{{ route('admin.categories.index') }}" class="kt-stat"><strong>{{ $stats['categories'] }}</strong>жанров</a>
        <a href="{{ route('admin.users.index') }}" class="kt-stat"><strong>{{ $stats['users'] }}</strong>зрителей</a>
        <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="kt-stat {{ $stats['pending'] ? 'is-attention' : '' }}">
            <strong>{{ $stats['pending'] }}</strong>отзывов ждут проверки
        </a>
    </div>

    <div class="row">
        {{-- Таблица лидеров: фильмы с самой высокой средней оценкой --}}
        <div class="col-xl-7">
            <div class="card">
                <div class="card-header d-flex align-items-baseline">
                    <h2 class="card-title">Лучшие фильмы по оценкам зрителей</h2>
                    <a href="{{ route('admin.ratings.index') }}" class="ml-auto small">Все оценки</a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table kt-ladder">
                        <thead>
                        <tr><th class="text-center">Место</th><th>Фильм</th><th>Средняя оценка</th><th class="text-right">Оценок</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($topFilms as $film)
                            <tr>
                                <td class="kt-place"><span>{{ $loop->iteration }}</span></td>
                                <td>
                                    <a href="{{ route('admin.films.show', $film) }}" class="kt-film">{{ $film->name }}</a>
                                    <div class="small text-muted">{{ $film->country?->name ?? 'Страна не указана' }}, {{ $film->year_of_issue }}</div>
                                </td>
                                <td>
                                    <span class="kt-score">{{ number_format($film->ratings_avg_grade, 2, ',') }}</span>
                                    <div class="kt-grade" title="{{ number_format($film->ratings_avg_grade, 2, ',') }} из 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            {{-- каждое деление заполнено на ту долю балла, которую фильм набрал --}}
                                            <i style="--fill: {{ max(0, min(1, $film->ratings_avg_grade - $i + 1)) * 100 }}%"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td class="text-right">{{ $film->ratings_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="kt-empty">Зрители ещё не ставили оценок</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Очередь модерации: одобрить или удалить отзыв, не уходя с главной --}}
        <div class="col-xl-5">
            <div class="card">
                <div class="card-header d-flex align-items-baseline">
                    <h2 class="card-title">Ждут проверки</h2>
                    <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="ml-auto small">Все отзывы на проверке</a>
                </div>
                @if ($pendingReviews->isEmpty())
                    <div class="kt-empty"><img src="{{ asset('img/popcorn.png') }}" alt="">Все отзывы проверены, можно брать попкорн</div>
                @else
                    <ul class="kt-queue">
                        @foreach ($pendingReviews as $review)
                            <li>
                                <div class="d-flex justify-content-between">
                                    <span class="kt-who">{{ $review->user?->fio ?? 'Удалённый пользователь' }}</span>
                                    <span class="kt-where">{{ $review->created_at?->format('d.m H:i') }}</span>
                                </div>
                                <div class="kt-where">о фильме «{{ $review->film?->name ?? 'удалён' }}»</div>
                                <p class="kt-msg">{{ \Illuminate\Support\Str::limit($review->message, 140) }}</p>
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check mr-1"></i>Одобрить</button>
                                </form>
                                @include('admin.partials.delete-button', [
                                    'action' => route('admin.reviews.destroy', $review),
                                    'confirm' => 'Удалить отзыв?',
                                    'label' => 'Удалить',
                                ])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
