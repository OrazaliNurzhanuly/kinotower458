<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Список пользователей. Фильтр status:
     *  active  — только активные (по умолчанию),
     *  deleted — только удалённые (onlyTrashed),
     *  all     — все (withTrashed).
     */
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['active', 'deleted', 'all'], true)
            ? $request->query('status')
            : 'active';

        $users = User::with('gender')
            ->withCount(['reviews', 'ratings'])
            ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
            ->when($status === 'all', fn ($q) => $q->withTrashed())
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    /** Удаление — мягкое: заполняется deleted_at, пользователя можно восстановить */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', "Пользователь {$user->email} удалён");
    }

    /** Восстановление удалённого пользователя (маршрут с withTrashed()) */
    public function restore(User $user): RedirectResponse
    {
        $user->restore();

        return back()->with('success', "Пользователь {$user->email} восстановлен");
    }
}
