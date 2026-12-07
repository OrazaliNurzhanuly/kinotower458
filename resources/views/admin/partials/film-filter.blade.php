{{-- Выбор фильма для страниц отзывов и оценок. $route — маршрут списка, $withStatus — показать фильтр статуса отзыва --}}
<div class="card card-outline card-secondary">
    <div class="card-body">
        <form method="GET" action="{{ route($route) }}" class="form-row align-items-end">
            <div class="col-md-5 mb-2">
                <label for="film_id" class="mb-1">Фильм</label>
                <select id="film_id" name="film_id" class="form-control">
                    <option value="">Все фильмы</option>
                    @foreach ($films as $f)
                        <option value="{{ $f->id }}" @selected(($filters['film_id'] ?? null) == $f->id)>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            @if (!empty($withStatus))
                @include('admin.reviews.status-select')
            @endif
            <div class="col-md-3 mb-2 text-nowrap">
                <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Показать</button>
                <a href="{{ route($route) }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
            </div>
        </form>
    </div>
</div>
