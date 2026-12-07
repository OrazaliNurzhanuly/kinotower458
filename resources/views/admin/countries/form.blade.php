@extends('admin.layouts.app')

{{-- Одна форма на добавление и изменение: если у модели есть id — это изменение --}}
@section('title', $country->exists ? 'Изменение страны' : 'Новая страна')

@section('content')
    <div class="card card-primary" style="max-width:600px">
        <form method="POST"
              action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
            @csrf
            @if ($country->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $country->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required maxlength="100" autofocus>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
