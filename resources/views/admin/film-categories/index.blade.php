@extends('admin.layouts.app')

@section('title', "Жанры фильма «{$film->name}»")

@section('actions')
    <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить жанр</a>
@endsection

@section('content')
    <div class="card" style="max-width:700px">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead><tr><th style="width:80px">ID</th><th>Жанр</th><th style="width:80px"></th></tr></thead>
                <tbody>
                @forelse ($film->categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td class="text-right">
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.films.categories.destroy', [$film, $category]),
                                'confirm' => "Убрать жанр «{$category->name}» у фильма?",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">У фильма пока нет жанров</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К фильму</a>
@endsection
