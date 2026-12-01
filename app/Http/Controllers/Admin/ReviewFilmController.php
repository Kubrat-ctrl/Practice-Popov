<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewFilmController extends Controller
{
    /** Все отзывы или отзывы выбранного фильма (/admin/films/{film}/reviews) */
    public function index(?Film $film = null)
    {
        $query = Review::with([
            'film' => fn ($q) => $q->withTrashed(),
            'user' => fn ($q) => $q->withTrashed(),
        ])->orderByDesc('id');

        if ($film) {
            $query->where('film_id', $film->id);
        }

        return view('admin.reviews.index', [
            'reviews' => $query->paginate(10),
            'film' => $film,
        ]);
    }

    /** Одобрение отзыва */
    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Отзыв одобрен.');
    }

    /** Удаление отзыва (мягкое, SoftDeletes) */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён.');
    }
}
