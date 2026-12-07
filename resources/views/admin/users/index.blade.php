@extends('admin.layouts.app')

@section('title', 'Пользователи')

@section('content')
    {{-- Вкладки-фильтры --}}
    <ul class="nav nav-pills mb-3">
        @foreach (['active' => 'Активные', 'deleted' => 'Удалённые', 'all' => 'Все'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('admin.users.index', ['status' => $key]) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th><th>ФИО</th><th>Email</th><th>Пол</th><th>Дата рождения</th>
                    <th>Отзывы</th><th>Оценки</th><th>Регистрация</th><th>Статус</th><th style="width:130px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender?->name ?? '—' }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $user->reviews_count }}</td>
                        <td>{{ $user->ratings_count }}</td>
                        <td>{{ $user->created_at?->format('d.m.Y') }}</td>
                        <td>
                            @if ($user->trashed())
                                <span class="badge badge-danger">удалён {{ $user->deleted_at->format('d.m.Y') }}</span>
                            @else
                                <span class="badge badge-success">активен</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-undo"></i> Восстановить</button>
                                </form>
                            @else
                                @include('admin.partials.delete-button', [
                                    'action' => route('admin.users.destroy', $user),
                                    'confirm' => "Удалить пользователя {$user->email}?",
                                ])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">Пользователей нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
