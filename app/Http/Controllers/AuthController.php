<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create($data);
        return redirect()->route('view.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|'
        ]);

        if (auth()->attempt($data)) {
            $request->session()->regenerate();
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.products');
            } else {
                return redirect()->route('view.profile');
            }
        }
        return back()->withErrors([
            'email' => 'Ошибка данных',
        ]);
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('view.main');
    }

    public function updateUser(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required|regex:/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/',
        ]);

        $user = User::findOrFail($id);
        $user->update($data);
        return redirect()->route('view.profile');
    }
}
