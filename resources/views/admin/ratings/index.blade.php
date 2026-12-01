@extends('admin.layouts.app')

@section('title', $film ? 'Оценки фильма «' . $film->name . '»' : 'Все оценки')

@section('content')
    <div class="card">
        @if ($film)
            <div class="card-header">
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-default">Все оценки</a>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">К списку фильмов</a>
                <span class="ml-3">
                    Средняя оценка:
                    <strong>{{ $average !== null ? number_format($average, 1) : '—' }}</strong>
                </span>
            </div>
        @endif
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    @unless ($film) <th>Фильм</th> @endunless
                    <th>Пользователь</th>
                    <th>Оценка</th>
                    <th>Дата</th>
                    <th style="width: 100px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        @unless ($film)
                            <td>
                                <a href="{{ route('admin.films.ratings.index', $rating->film_id) }}">
                                    {{ $rating->film?->name ?? '—' }}
                                </a>
                            </td>
                        @endunless
                        <td>{{ $rating->user?->fio ?? '—' }}</td>
                        <td><span class="badge badge-info">{{ $rating->ball }}</span></td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST"
                                  onsubmit="return confirm('Удалить оценку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Оценок нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer">{{ $ratings->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
@endsection
