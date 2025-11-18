<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $users = User::orderBy('id', 'asc')->get();
        return view('users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Admin tidak boleh menghapus akun sendiri.');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
