<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private const ROLES_OPERATIVOS = ['Recepcion', 'Tecnico', 'Almacen'];

    public function personal()
    {
        return $this->index();
    }

    public function index()
    {
        $roles = Role::whereIn('nombre', self::ROLES_OPERATIVOS)->get();
        $empleados = User::with('role')
            ->whereIn('role_id', $roles->pluck('id'))
            ->orderBy('id', 'desc')
            ->get();
        $usuarios = $empleados;
        return view('admin.personal', compact('empleados', 'usuarios', 'roles'));
    }

    public function create()
    {
        $roles = Role::whereIn('nombre', self::ROLES_OPERATIVOS)->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $rolesPermitidosIds = Role::whereIn('nombre', self::ROLES_OPERATIVOS)->pluck('id')->toArray();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role_id'  => ['required', 'integer', function ($attr, $val, $fail) use ($rolesPermitidosIds) {
                if (!in_array((int)$val, $rolesPermitidosIds, true)) {
                    $fail('El rol seleccionado no está permitido para creación de personal.');
                }
            }],
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->telefono = $request->telefono;
        $user->password = Hash::make($request->password);
        $user->role_id = (int) $request->role_id;
        $user->activo = true;
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.personal')
            ->with('success', 'Cuenta de personal creada exitosamente.');
    }

    public function toggleEstado($id)
    {
        $usuario = User::with('role')->findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }
        if ($usuario->role && strtolower($usuario->role->nombre) === 'administrador') {
            return back()->with('error', 'No se permite desactivar una cuenta de Administrador.');
        }

        $usuario->activo = !$usuario->activo;
        $usuario->save();

        $estadoTexto = $usuario->activo ? 'activado' : 'dado de baja';
        return back()->with('success', "El usuario {$usuario->name} ha sido {$estadoTexto}.");
    }

    public function cambiarRol(Request $request, $id)
    {
        $usuario = User::with('role')->findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return back()->with('error', 'No puedes modificar tu propio rol.');
        }
        if ($usuario->role && strtolower($usuario->role->nombre) === 'administrador') {
            return back()->with('error', 'No se permite modificar el rol de un Administrador.');
        }

        $rolesPermitidosIds = Role::whereIn('nombre', self::ROLES_OPERATIVOS)->pluck('id')->toArray();
        $request->validate([
            'role_id' => ['required', 'integer', function ($attr, $val, $fail) use ($rolesPermitidosIds) {
                if (!in_array((int)$val, $rolesPermitidosIds, true)) {
                    $fail('Rol no autorizado.');
                }
            }],
        ]);

        $usuario->role_id = (int) $request->role_id;
        $usuario->save();

        return back()->with('success', "Rol actualizado correctamente para {$usuario->name}.");
    }
}