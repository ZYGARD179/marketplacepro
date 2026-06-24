<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario de perfil del usuario.
     */
    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Actualiza los datos del perfil.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'city' => ['nullable', 'string', 'max:120'],
        ];

        if (in_array($user->role, ['vendedor', 'admin'])) {
            $rules = array_merge($rules, [
                'store_name' => ['required', 'string', 'max:150'],
                'main_category' => ['required', 'string', 'max:120'],
                'phone' => ['required', 'string', 'max:30'],
                'store_description' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        $validated = $request->validate($rules, [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'store_name.required' => 'El nombre de la tienda es obligatorio.',
            'main_category.required' => 'La categoría principal es obligatoria.',
            'phone.required' => 'El teléfono es obligatorio.',
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Perfil actualizado correctamente.');
    }
}