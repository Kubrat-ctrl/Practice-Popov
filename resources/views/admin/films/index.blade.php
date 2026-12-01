@extends('admin.layouts.app')

@section('title', 'Фильмы')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить фильм
            </a>
        </div>

        {{-- Фильтры --}}
        <div class="card-body border-bottom">
            <form action="{{ route('admin.films.index') }}" method="GET" class="form-inline">
                <label for="country_id" class="mr-2">Страна</label>
                <select name="country_id" id="country_id" class="form-control mr-3">
                    <option value="">Все</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>

                <label for="category_id" class="mr-2">Жанр</label>
                <select name="category_id" id="category_id" class="form-control mr-3">
                    <option value="">Все</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-info mr-2">Применить</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">Сбросить</a>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    <th>Название</th>
                    <th>Страна</th>
                    <th>Жанры</th>
                    <th>Год</th>
                    <th>Длит., мин</th>
                    <th>Возраст</th>
                    <th style="width: 280px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td>{{ $film->name }}</td>
                        <td>{{ $film->country->name }}</td>
                        <td>
                            @forelse ($film->categories as $category)
                                <span class="badge badge-info">{{ $category->name }}</span>
                            @empty
                                <span class="text-muted">—</span>
                            @endforelse
                        </td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }}</td>
                        <td>{{ $film->age }}+</td>
                        <td>
                            <a href="{{ route('admin.films.reviews.index', $film) }}" class="btn btn-sm btn-warning"
                               title="Отзывы"><i class="fas fa-comments"></i></a>
                            <a href="{{ route('admin.films.ratings.index', $film) }}" class="btn btn-sm btn-success"
                               title="Оценки"><i class="fas fa-star"></i></a>
                            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-sm btn-secondary"
                               title="Жанры фильма"><i class="fas fa-tags"></i></a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-info"
                               title="Изменить"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить фильм «{{ $film->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Фильмов не найдено</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($films->hasPages())
            <div class="card-footer">{{ $films->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
@endsection
