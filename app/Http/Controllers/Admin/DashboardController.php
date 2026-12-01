<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'filmsCount' => Film::count(),
            'usersCount' => User::count(),
            'categoriesCount' => Category::count(),
            'reviewsCount' => Review::count(),
        ]);
    }
}
