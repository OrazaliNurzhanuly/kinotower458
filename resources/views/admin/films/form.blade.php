@extends('admin.layouts.app')

@section('title', $film->exists ? 'Изменение фильма' : 'Новый фильм')

@section('content')
    <div class="card card-primary" style="max-width:800px">
        <form method="POST" action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
            @csrf
            @if ($film->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $film->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="country_id">Страна</label>
                        <select id="country_id" name="country_id" class="form-control @error('country_id') is-invalid @enderror">
                            <option value="">— не указана —</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        @error('country_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="age">Возрастное ограничение *</label>
                        <select id="age" name="age" class="form-control @error('age') is-invalid @enderror" required>
                            @foreach (\App\Http\Controllers\Admin\FilmController::AGES as $age)
                                <option value="{{ $age }}" @selected(old('age', $film->age) == $age)>{{ $age }}+</option>
                            @endforeach
                        </select>
                        @error('age')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="year_of_issue">Год выпуска *</label>
                        <input type="number" id="year_of_issue" name="year_of_issue" value="{{ old('year_of_issue', $film->year_of_issue) }}"
                               class="form-control @error('year_of_issue') is-invalid @enderror" required min="1901" max="{{ now()->year + 5 }}">
                        @error('year_of_issue')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="duration">Длительность, мин *</label>
                        <input type="number" id="duration" name="duration" value="{{ old('duration', $film->duration) }}"
                               class="form-control @error('duration') is-invalid @enderror" required min="1" max="1000">
                        @error('duration')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                @foreach (['link_video' => 'Ссылка на видео *', 'link_img' => 'Ссылка на постер', 'link_kinopoisk' => 'Ссылка на Кинопоиск'] as $field => $label)
                    <div class="form-group">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="url" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $film->$field) }}"
                               class="form-control @error($field) is-invalid @enderror" maxlength="255" placeholder="https://"
                               @if ($field === 'link_video') required @endif>
                        @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                @endforeach
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ $film->exists ? route('admin.films.show', $film) : route('admin.films.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
