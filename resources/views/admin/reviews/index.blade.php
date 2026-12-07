@extends('admin.layouts.app')

@section('title', $film ? "Отзывы к фильму «{$film->name}»" : 'Все отзывы')

@section('content')
    @include('admin.partials.film-filter', [
        'route' => 'admin.reviews.index',
        'withStatus' => true,
    ])

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    @unless ($film)<th>Фильм</th>@endunless
                    <th>Автор</th><th>Отзыв</th><th>Дата</th><th>Статус</th><th style="width:150px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        @unless ($film)
                            <td>
                                @if ($review->film)
                                    <a href="{{ route('admin.reviews.index', ['film_id' => $review->film_id]) }}">{{ $review->film->name }}</a>
                                @else — @endif
                            </td>
                        @endunless
                        <td>{{ $review->user?->fio ?? '—' }}<br><small class="text-muted">{{ $review->user?->email }}</small></td>
                        <td style="max-width:420px">{{ $review->message }}</td>
                        <td class="text-nowrap">{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">одобрен</span>
                            @else
                                <span class="badge badge-warning">на модерации</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            @unless ($review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm" title="Одобрить"><i class="fas fa-check"></i> Одобрить</button>
                                </form>
                            @endunless
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.reviews.destroy', $review),
                                'confirm' => 'Удалить отзыв?',
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Отзывов нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <span class="text-muted">Всего: {{ $reviews->total() }}</span>
            {{ $reviews->links() }}
        </div>
    </div>

    @if ($film)
        <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К фильму</a>
    @endif
@endsection
