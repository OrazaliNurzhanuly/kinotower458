@extends('admin.layouts.app')

@section('title', 'Фильмы')

@section('actions')
    <a href="{{ route('admin.films.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить фильм</a>
@endsection

@section('content')
    {{-- Фильтры: обычная GET-форма, параметры попадают в адресную строку --}}
    <div class="card card-outline card-secondary">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.films.index') }}" class="form-row align-items-end">
                <div class="col-md-4 mb-2">
                    <label for="search" class="mb-1">Название</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Поиск">
                </div>
                <div class="col-md-3 mb-2">
                    <label for="country_id" class="mb-1">Страна</label>
                    <select id="country_id" name="country_id" class="form-control">
                        <option value="">Все страны</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(($filters['country_id'] ?? null) == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="category_id" class="mb-1">Жанр</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">Все жанры</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2 text-nowrap">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Найти</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th><th>Название</th><th>Страна</th><th>Жанры</th>
                    <th>Год</th><th>Длит.</th><th>Возраст</th><th>Рейтинг</th><th style="width:150px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></td>
                        <td>{{ $film->country?->name ?? '—' }}</td>
                        <td>
                            @foreach ($film->categories as $category)
                                <span class="badge badge-info">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }} мин</td>
                        <td>{{ $film->age }}+</td>
                        <td>{{ $film->ratings_avg_grade ? number_format($film->ratings_avg_grade, 1) : '—' }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.films.show', $film) }}" class="btn btn-secondary btn-sm" title="Подробнее"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-info btn-sm" title="Изменить"><i class="fas fa-pen"></i></a>
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.films.destroy', $film),
                                'confirm' => "Удалить фильм «{$film->name}»?",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Фильмы не найдены</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <span class="text-muted">Найдено: {{ $films->total() }}</span>
            {{ $films->links() }}
        </div>
    </div>
@endsection
