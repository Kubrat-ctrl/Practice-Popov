<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** Список пользователей: активные или удалённые (?trashed=1) */
    public function index(Request $request)
    {
        $trashed = $request->boolean('trashed');

        $query = User::with('gender')->orderBy('id');

        if ($trashed) {
            $query->onlyTrashed();
        }

        return view('admin.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
            'trashed' => $trashed,
        ]);
    }

    /** Удаление (мягкое, SoftDeletes) */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён.');
    }

    /** Восстановление удалённого пользователя */
    public function restore(int $id): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Пользователь восстановлен.');
    }
}
