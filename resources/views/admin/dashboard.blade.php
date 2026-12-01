@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner"><h3>{{ $filmsCount }}</h3><p>Фильмы</p></div>
                <div class="icon"><i class="fas fa-film"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner"><h3>{{ $categoriesCount }}</h3><p>Категории</p></div>
                <div class="icon"><i class="fas fa-tags"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner"><h3>{{ $usersCount }}</h3><p>Пользователи</p></div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner"><h3>{{ $reviewsCount }}</h3><p>Отзывы</p></div>
                <div class="icon"><i class="fas fa-comments"></i></div>
            </div>
        </div>
    </div>
@endsection
