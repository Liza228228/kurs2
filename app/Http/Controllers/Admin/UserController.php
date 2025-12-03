<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('login', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Фильтр по роли
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Фильтр по статусу
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_blocked', 0);
            } elseif ($request->status === 'blocked') {
                $query->where('is_blocked', 1);
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'unique:'.User::class, 'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/'],
            'login' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'integer', 'in:2,3'], // Только администратор (2) или менеджер (3)
        ], [
            'last_name.required' => 'Поле "Фамилия" обязательно для заполнения.',
            'last_name.string' => 'Поле "Фамилия" должно быть строкой.',
            'last_name.max' => 'Поле "Фамилия" не должно превышать 100 символов.',
            'first_name.required' => 'Поле "Имя" обязательно для заполнения.',
            'first_name.string' => 'Поле "Имя" должно быть строкой.',
            'first_name.max' => 'Поле "Имя" не должно превышать 100 символов.',
            'phone.required' => 'Поле "Телефон" обязательно для заполнения.',
            'phone.string' => 'Поле "Телефон" должно быть строкой.',
            'phone.max' => 'Поле "Телефон" не должно превышать 20 символов.',
            'phone.unique' => 'Пользователь с таким телефоном уже зарегистрирован.',
            'phone.regex' => 'Телефон должен быть в формате +7 (XXX) XXX-XX-XX.',
            'login.required' => 'Поле "Логин" обязательно для заполнения.',
            'login.string' => 'Поле "Логин" должно быть строкой.',
            'login.max' => 'Поле "Логин" не должно превышать 20 символов.',
            'login.unique' => 'Пользователь с таким логином уже зарегистрирован.',
            'password.required' => 'Поле "Пароль" обязательно для заполнения.',
            'password.string' => 'Поле "Пароль" должно быть строкой.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'role.required' => 'Поле "Роль" обязательно для заполнения.',
            'role.integer' => 'Поле "Роль" должно быть числом.',
            'role.in' => 'Роль должна быть администратором или менеджером.',
        ]);

        // Очистка телефона от форматирования для сохранения
        $phone = preg_replace('/\D/', '', $request->phone);
        if (strlen($phone) === 11 && $phone[0] === '7') {
            $phone = '+' . $phone;
        } elseif (strlen($phone) === 10) {
            $phone = '+7' . $phone;
        }

        User::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'phone' => $phone,
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_blocked' => 0,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно создан.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,'.$user->id, 'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/'],
            'login' => ['required', 'string', 'max:20', 'unique:users,login,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'integer', 'in:1,2,3'],
            'is_blocked' => ['required', 'boolean'],
        ], [
            'last_name.required' => 'Поле "Фамилия" обязательно для заполнения.',
            'last_name.string' => 'Поле "Фамилия" должно быть строкой.',
            'last_name.max' => 'Поле "Фамилия" не должно превышать 100 символов.',
            'first_name.required' => 'Поле "Имя" обязательно для заполнения.',
            'first_name.string' => 'Поле "Имя" должно быть строкой.',
            'first_name.max' => 'Поле "Имя" не должно превышать 100 символов.',
            'phone.required' => 'Поле "Телефон" обязательно для заполнения.',
            'phone.string' => 'Поле "Телефон" должно быть строкой.',
            'phone.max' => 'Поле "Телефон" не должно превышать 20 символов.',
            'phone.unique' => 'Пользователь с таким телефоном уже зарегистрирован.',
            'phone.regex' => 'Телефон должен быть в формате +7 (XXX) XXX-XX-XX.',
            'login.required' => 'Поле "Логин" обязательно для заполнения.',
            'login.string' => 'Поле "Логин" должно быть строкой.',
            'login.max' => 'Поле "Логин" не должно превышать 20 символов.',
            'login.unique' => 'Пользователь с таким логином уже зарегистрирован.',
            'password.string' => 'Поле "Пароль" должно быть строкой.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'role.required' => 'Поле "Роль" обязательно для заполнения.',
            'role.integer' => 'Поле "Роль" должно быть числом.',
            'role.in' => 'Роль должна быть пользователем, администратором или менеджером.',
            'is_blocked.required' => 'Поле "Статус блокировки" обязательно для заполнения.',
            'is_blocked.boolean' => 'Поле "Статус блокировки" должно быть логическим значением.',
        ]);

        // Очистка телефона от форматирования для сохранения
        $phone = preg_replace('/\D/', '', $request->phone);
        if (strlen($phone) === 11 && $phone[0] === '7') {
            $phone = '+' . $phone;
        } elseif (strlen($phone) === 10) {
            $phone = '+7' . $phone;
        }

        $data = [
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'phone' => $phone,
            'login' => $request->login,
            'role' => $request->role,
            'is_blocked' => $request->is_blocked,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно обновлен.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно удален.');
    }
}

