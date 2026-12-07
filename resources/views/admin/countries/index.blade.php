@extends('admin.layouts.app')

@section('title', 'Страны')

@section('actions')
    <a href="{{ route('admin.countries.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить страну</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr><th style="width:80px">ID</th><th>Название</th><th>Фильмов</th><th style="width:120px"></th></tr>
                </thead>
                <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->films_count }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-info btn-sm" title="Изменить"><i class="fas fa-pen"></i></a>
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.countries.destroy', $country),
                                'confirm' => "Удалить страну «{$country->name}»?",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Стран пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($countries->hasPages())
            <div class="card-footer">{{ $countries->links() }}</div>
        @endif
    </div>
@endsection
