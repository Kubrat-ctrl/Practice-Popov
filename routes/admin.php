<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Все маршруты имеют префикс /admin (см. RouteServiceProvider)
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Имена маршрутов: admin.countries.index, admin.categories.create и т.д.
    Route::name('admin.')->group(function () {
        Route::resource('countries', CountryController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::resource('films', FilmController::class)->except(['show']);
        // Жанры фильма: /admin/films/{film}/categories (admin.films.categories.*)
        Route::resource('films.categories', CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        // Пользователи: список (активные / удалённые), удаление, восстановление
        Route::resource('users', UserController::class)->only(['index', 'destroy']);
        Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

        // Отзывы: все отзывы и отзывы выбранного фильма
        Route::get('films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('films.reviews.index');
        Route::resource('reviews', ReviewFilmController::class)->only(['index', 'destroy']);
        Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');

        // Оценки: все оценки и оценки выбранного фильма
        Route::get('films/{film}/ratings', [RatingFilmController::class, 'index'])->name('films.ratings.index');
        Route::resource('ratings', RatingFilmController::class)->only(['index', 'destroy']);
    });
});
