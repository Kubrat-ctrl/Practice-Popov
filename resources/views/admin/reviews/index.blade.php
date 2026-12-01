@extends('admin.layouts.app')

@section('title', $film ? 'Отзывы к фильму «' . $film->name . '»' : 'Все отзывы')

@section('content')
    <div class="card">
        @if ($film)
            <div class="card-header">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-default">Все отзывы</a>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">К списку фильмов</a>
            </div>
        @endif
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    @unless ($film) <th>Фильм</th> @endunless
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th style="width: 150px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        @unless ($film)
                            <td>
                                <a href="{{ route('admin.films.reviews.index', $review->film_id) }}">
                                    {{ $review->film?->name ?? '—' }}
                                </a>
                            </td>
                        @endunless
                        <td>{{ $review->user?->fio ?? '—' }}</td>
                        <td>{{ $review->message }}</td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">Одобрен</span>
                            @else
                                <span class="badge badge-warning">На модерации</span>
                            @endif
                        </td>
                        <td>
                            @unless ($review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Одобрить">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endunless
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить отзыв?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Отзывов нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer">{{ $reviews->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
@endsection
