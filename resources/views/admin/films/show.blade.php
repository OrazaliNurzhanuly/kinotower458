@extends('admin.layouts.app')

@section('title', $film->name)

@section('actions')
    <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-info"><i class="fas fa-pen"></i> Изменить</a>
    @include('admin.partials.delete-button', [
        'action' => route('admin.films.destroy', $film),
        'confirm' => "Удалить фильм «{$film->name}»?",
        'label' => 'Удалить',
    ])
@endsection

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    @if ($film->link_img)
                        <img src="{{ $film->link_img }}" alt="Постер" class="img-fluid rounded">
                    @else
                        <div class="text-muted py-5"><i class="fas fa-image fa-3x"></i><br>Нет постера</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tr><th style="width:220px">Страна</th><td>{{ $film->country?->name ?? '—' }}</td></tr>
                        <tr><th>Год выпуска</th><td>{{ $film->year_of_issue }}</td></tr>
                        <tr><th>Длительность</th><td>{{ $film->duration }} мин</td></tr>
                        <tr><th>Возрастное ограничение</th><td>{{ $film->age }}+</td></tr>
                        <tr>
                            <th>Жанры</th>
                            <td>
                                @forelse ($film->categories as $category)
                                    <span class="badge badge-info">{{ $category->name }}</span>
                                @empty
                                    <span class="text-muted">не указаны</span>
                                @endforelse
                                <a href="{{ route('admin.films.categories.index', $film) }}" class="ml-2">управлять</a>
                            </td>
                        </tr>
                        <tr>
                            <th>Видео</th>
                            <td><a href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer">{{ $film->link_video }}</a></td>
                        </tr>
                        <tr>
                            <th>Кинопоиск</th>
                            <td>
                                @if ($film->link_kinopoisk)
                                    <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener noreferrer">{{ $film->link_kinopoisk }}</a>
                                @else — @endif
                            </td>
                        </tr>
                        <tr><th>Добавлен</th><td>{{ $film->created_at?->format('d.m.Y H:i') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4">
                    <a href="{{ route('admin.films.categories.index', $film) }}" class="small-box bg-info d-block">
                        <div class="inner"><h3>{{ $film->categories->count() }}</h3><p>Жанры фильма</p></div>
                        <div class="icon"><i class="fas fa-tags"></i></div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}" class="small-box bg-warning d-block">
                        <div class="inner">
                            <h3>{{ $film->reviews_count }}</h3>
                            <p>Отзывы ({{ $pendingReviews }} на модерации)</p>
                        </div>
                        <div class="icon"><i class="fas fa-comments"></i></div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}" class="small-box bg-success d-block">
                        <div class="inner">
                            <h3>{{ $film->ratings_avg_grade ? number_format($film->ratings_avg_grade, 1) : '—' }}</h3>
                            <p>Рейтинг ({{ $film->ratings_count }} оценок)</p>
                        </div>
                        <div class="icon"><i class="fas fa-star"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.films.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К списку фильмов</a>
@endsection
