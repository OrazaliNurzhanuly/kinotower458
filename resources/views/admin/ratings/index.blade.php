@extends('admin.layouts.app')

@section('title', $film ? "Оценки фильма «{$film->name}»" : 'Все оценки')

@section('content')
    @include('admin.partials.film-filter', ['route' => 'admin.ratings.index'])

    <div class="row">
        <div class="col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-star"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Средняя оценка</span>
                    <span class="info-box-number">{{ $stats->avg_grade ? number_format($stats->avg_grade, 2) : '—' }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-list-ol"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Всего оценок</span>
                    <span class="info-box-number">{{ $stats->total }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    @unless ($film)<th>Фильм</th>@endunless
                    <th>Пользователь</th><th>Оценка</th><th>Дата</th><th style="width:80px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        @unless ($film)
                            <td>
                                @if ($rating->film)
                                    <a href="{{ route('admin.ratings.index', ['film_id' => $rating->film_id]) }}">{{ $rating->film->name }}</a>
                                @else — @endif
                            </td>
                        @endunless
                        <td>{{ $rating->user?->fio ?? '—' }}<br><small class="text-muted">{{ $rating->user?->email }}</small></td>
                        <td class="text-warning text-nowrap">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $rating->grade ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                            <span class="text-dark ml-1">{{ $rating->grade }}</span>
                        </td>
                        <td class="text-nowrap">{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td class="text-right">
                            @include('admin.partials.delete-button', [
                                'action' => route('admin.ratings.destroy', $rating),
                                'confirm' => 'Удалить оценку?',
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Оценок нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer">{{ $ratings->links() }}</div>
        @endif
    </div>

    @if ($film)
        <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К фильму</a>
    @endif
@endsection
