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
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'unique:'.User::class, 'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/'],
            'login' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 'string', 'min:8'],
        ]);

        // Очистка телефона от форматирования для сохранения
        $phone = preg_replace('/\D/', '', $request->phone);
        if (strlen($phone) === 11 && $phone[0] === '7') {
            $phone = '+' . $phone;
        } elseif (strlen($phone) === 10) {
            $phone = '+7' . $phone;
        }

        $user = User::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'phone' => $phone,
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role' => 1, // Роль 1 - обычный пользователь
            'is_blocked' => 0,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Редирект в зависимости от роли пользователя
        if ($user->role === 2) {
            return redirect(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 3) {
            return redirect(route('manager.dashboard', absolute: false));
        } else {
            // Обычный пользователь (роль 1)
            return redirect(route('index', absolute: false));
        }
    }
}
