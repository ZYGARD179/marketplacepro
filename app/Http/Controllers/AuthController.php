<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()
                ->route('dashboard')
                ->with('success', 'Inicio de sesión exitoso.');
        }

        return back()
            ->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ])
            ->onlyInput('email');
    }

    public function showRegister(Request $request)
    {
        $tipo = $request->query('tipo', 'comprador');
        $plan = $request->query('plan', 'freemium');

        if (!in_array($tipo, ['comprador', 'vendedor'])) {
            $tipo = 'comprador';
        }

        if (!in_array($plan, ['freemium', 'pro', 'enterprise'])) {
            $plan = 'freemium';
        }

        return view('auth.register', compact('tipo', 'plan'));
    }

    public function register(Request $request)
    {
        $role = $request->input('role', 'comprador');

        if (!in_array($role, ['comprador', 'vendedor'])) {
            $role = 'comprador';
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'city' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['comprador', 'vendedor'])],
            'plan' => ['nullable', Rule::in(['freemium', 'pro', 'enterprise'])],
        ];

        if ($role === 'vendedor') {
            $rules['store_name'] = ['required', 'string', 'max:150'];
            $rules['main_category'] = ['required', 'string', 'max:100'];
            $rules['phone'] = ['required', 'string', 'max:30'];
            $rules['store_description'] = ['nullable', 'string', 'max:500'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'city.required' => 'La ciudad es obligatoria.',
            'store_name.required' => 'El nombre de tienda es obligatorio para vendedores.',
            'main_category.required' => 'La categoría principal es obligatoria para vendedores.',
            'phone.required' => 'El teléfono es obligatorio para vendedores.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'city' => $validated['city'],
            'store_name' => $validated['store_name'] ?? null,
            'main_category' => $validated['main_category'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'store_description' => $validated['store_description'] ?? null,
            'plan' => $validated['plan'] ?? 'freemium',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Registro completado correctamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('landing')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}