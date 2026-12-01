<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;

class RatingFilmController extends Controller
{
    /** Все оценки или оценки выбранного фильма (/admin/films/{film}/ratings) */
    public function index(?Film $film = null)
    {
        $query = Rating::with([
            'film' => fn ($q) => $q->withTrashed(),
            'user' => fn ($q) => $q->withTrashed(),
        ])->orderByDesc('id');

        if ($film) {
            $query->where('film_id', $film->id);
        }

        return view('admin.ratings.index', [
            'ratings' => $query->paginate(10),
            'film' => $film,
            'average' => $film ? $film->ratings()->avg('ball') : null,
        ]);
    }

    /** Удаление оценки */
    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена.');
    }
}
