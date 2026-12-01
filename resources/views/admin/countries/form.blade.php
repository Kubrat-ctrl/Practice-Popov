@extends('admin.layouts.app')

@section('title', isset($country) ? 'Изменение страны' : 'Добавление страны')

@section('content')
    <div class="card card-primary">
        <form action="{{ isset($country) ? route('admin.countries.update', $country) : route('admin.countries.store') }}"
              method="POST">
            @csrf
            @isset($country)
                @method('PUT')
            @endisset

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name" maxlength="50"
                           value="{{ old('name', $country->name ?? '') }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
