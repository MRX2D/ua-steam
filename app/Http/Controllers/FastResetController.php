<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FastResetController extends Controller
{
    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Акаунт на такий імейл не зареєстрований!']);
        }

        session(['reset_email' => $user->email]);
        return redirect('/fast-reset');
    }

    public function showResetForm()
    {
        if (!session('reset_email')) {
            return redirect('/login');
        }
        return view('auth.fast-reset');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:4|confirmed', 
        ]);

        $user = User::where('email', session('reset_email'))->first();
        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget('reset_email');

        return redirect('/login')->with('status', 'Пароль успішно змінено! Тепер ви можете увійти.');
    }
}