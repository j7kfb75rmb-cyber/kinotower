<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $trashed = $request->boolean('trashed');

        $users = User::with('gender')
            ->when($trashed, fn ($query) => $query->onlyTrashed())
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'trashed'));
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь удалён');
    }

    public function restore(User $user)
    {
        $user->restore();

        return redirect()->route('admin.users.index', ['trashed' => 1])
            ->with('success', 'Пользователь восстановлен');
    }
}