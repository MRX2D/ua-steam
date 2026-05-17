<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(\Illuminate\Http\Request $request)
    {
        // 1. Перевірка даних з твоїм КАСТОМНИМ повідомленням
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ], [
            // Саме ця строчка відповідає за твій текст:
            'email.unique' => 'На цей імейл вже створений акаунт, спробуйте інший!'
        ]);

        // 2. Створення нового користувача в базі
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        event(new \Illuminate\Auth\Events\Registered($user));

        // 3. Автоматичний вхід в акаунт після реєстрації
        \Illuminate\Support\Facades\Auth::login($user);

        // 4. Перенаправлення (кидаємо на головну сторінку)
        return redirect('/');
    }
}
