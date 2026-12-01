@extends('admin.layouts.app')

@section('title', 'Пользователи')

@section('content')
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link {{ !$trashed ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Активные</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $trashed ? 'active' : '' }}"
                       href="{{ route('admin.users.index', ['trashed' => 1]) }}">Удалённые</a>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>{{ $trashed ? 'Удалён' : 'Регистрация' }}</th>
                    <th style="width: 140px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender?->name ?? '—' }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ ($trashed ? $user->deleted_at : $user->created_at)?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($trashed)
                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-undo"></i> Восстановить
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Удалить пользователя «{{ $user->fio }}»?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Пользователей не найдено</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">{{ $users->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
@endsection
