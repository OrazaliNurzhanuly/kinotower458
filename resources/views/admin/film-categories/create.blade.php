@extends('admin.layouts.app')

@section('title', "Добавить жанр фильму «{$film->name}»")

@section('content')
    <div class="card card-primary" style="max-width:600px">
        <form method="POST" action="{{ route('admin.films.categories.store', $film) }}">
            @csrf
            <div class="card-body">
                @if ($categories->isEmpty())
                    <p class="text-muted mb-0">Все жанры уже добавлены к этому фильму.</p>
                @else
                    <div class="form-group">
                        <label for="category_id">Жанр</label>
                        <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">— выберите жанр —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                @endif
            </div>
            <div class="card-footer">
                @if ($categories->isNotEmpty())
                    <button type="submit" class="btn btn-primary">Добавить</button>
                @endif
                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
