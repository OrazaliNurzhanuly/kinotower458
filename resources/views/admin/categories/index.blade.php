@extends('admin.layouts.app')

@section('title', 'Жанры')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить жанр</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr><th style="width:80px">ID</th><th>Название</th><th>Родительский жанр</th><th>Фильмов</th><th style="width:120px"></th></tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td>{{ $category->films_count }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-info btn-sm" title="Изменить"><i class="fas fa-pen"></i></a>
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.categories.destroy', $category),
                                'confirm' => "Удалить жанр «{$category->name}»?",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Жанров пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="card-footer">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
