<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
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
        $emailInput = trim((string) $request->input('email', ''));
        $telefonoLimpio = preg_replace('/\D+/', '', (string) $request->input('telefono', ''));

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => $emailInput,
            'telefono' => $telefonoLimpio,
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    $existe = \Illuminate\Support\Facades\DB::table('users')
                        ->whereRaw('LOWER(email) = ?', [strtolower($value)])
                        ->exists();
                    if ($existe) {
                        $fail('Este correo electrónico ya se encuentra registrado en el sistema.');
                    }
                },
            ],
            'telefono' => ['required', 'digits:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre completo o razón social es obligatorio.',
            'name.max' => 'El nombre no puede exceder los 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un formato de correo electrónico válido (ejemplo: Usuario_1@dominio.com).',
            'telefono.required' => 'El número telefónico es obligatorio.',
            'telefono.digits' => 'El teléfono debe contener exactamente 10 dígitos numéricos.',
            'password.required' => 'Debes ingresar una contraseña de acceso.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres (puede incluir mayúsculas, minúsculas, números y signos).',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $roleCliente = \Illuminate\Support\Facades\DB::table('roles')
            ->whereRaw('LOWER(nombre) LIKE ?', ['%client%'])
            ->first();

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->telefono = $request->telefono;
        $user->password = Hash::make($request->password);
        $user->role_id = $roleCliente->id ?? 5;
        $user->activo = true;
        $user->save();

        \Illuminate\Support\Facades\DB::table('clientes')->updateOrInsert(
            ['user_id' => $user->id],
            ['created_at' => now(), 'updated_at' => now()]
        );

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Fallo envio correo verificacion: ' . $e->getMessage());
        }

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}