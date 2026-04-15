<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Persona;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        
        // Buscar usuario por username
        $usuario = Usuario::where('username', $request->username)->first();
        
        if (!$usuario) {
            return back()->withErrors(['username' => 'Usuario no encontrado'])->withInput();
        }
        
        // Verificar si está activo
        if (!$usuario->activo) {
            return back()->withErrors(['username' => 'Tu cuenta está desactivada. Contacta al administrador.']);
        }
        
        // Verificar si está bloqueado
        if ($usuario->bloqueado) {
            return back()->withErrors(['username' => 'Tu cuenta está bloqueada. Contacta al administrador.']);
        }
        
        // Verificar contraseña manualmente
        if (Hash::check($request->password, $usuario->password_hash)) {
            // Iniciar sesión manualmente
            Auth::login($usuario);
            
            // Actualizar último acceso y resetear intentos
            $usuario->ultimo_acceso = now();
            $usuario->intentos_fallidos = 0;
            $usuario->save();
            
            $request->session()->regenerate();
            
            return redirect()->route('dashboard');
        }
        
        // Incrementar intentos fallidos
        $usuario->increment('intentos_fallidos');
        
        // Bloquear después de 5 intentos
        if ($usuario->intentos_fallidos >= 5) {
            $usuario->bloqueado = true;
            $usuario->save();
            return back()->withErrors(['username' => 'Demasiados intentos fallidos. Cuenta bloqueada.']);
        }
        
        return back()->withErrors([
            'username' => 'Las credenciales no coinciden.',
        ])->withInput();
    }
    
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'curp' => 'required|string|max:18',
            'correo_institucional' => 'required|email|max:100',
            'telefono' => 'nullable|string|max:15',
            'fecha_nacimiento' => 'nullable|date',
            'username' => 'required|string|max:50|unique:usuario,username',
            'password' => 'required|string|min:6|confirmed',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Verificar si ya existe persona con esa CURP
            if (Persona::where('curp', $request->curp)->exists()) {
                return back()->withErrors(['curp' => 'Ya existe una persona con esta CURP'])->withInput();
            }
            
            // Verificar si ya existe persona con ese correo
            if (Persona::where('correo_institucional', $request->correo_institucional)->exists()) {
                return back()->withErrors(['correo_institucional' => 'Ya existe una persona con este correo'])->withInput();
            }
            
            // Obtener rol de Alumno (por defecto)
            $rolAlumno = Rol::where('nombre_rol', 'Alumno')->first();
            if (!$rolAlumno) {
                $rolAlumno = Rol::create([
                    'id_rol' => 3,
                    'nombre_rol' => 'Alumno',
                    'descripcion' => 'Estudiante - Consulta historial académico'
                ]);
            }
            
            // Obtener siguiente ID disponible
            $maxIdPersona = Persona::max('id_persona') ?? 0;
            $maxIdUsuario = Usuario::max('id_usuario') ?? 0;
            $nuevoIdPersona = $maxIdPersona + 1;
            $nuevoIdUsuario = $maxIdUsuario + 1;
            
            // Crear persona
            $persona = Persona::create([
                'id_persona' => $nuevoIdPersona,
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'curp' => $request->curp,
                'correo_institucional' => $request->correo_institucional,
                'telefono' => $request->telefono,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'activo' => true
            ]);
            
            // Crear usuario
            $usuario = Usuario::create([
                'id_usuario' => $nuevoIdUsuario,
                'username' => $request->username,
                'password_hash' => Hash::make($request->password),
                'id_persona' => $persona->id_persona,
                'id_rol' => $rolAlumno->id_rol,
                'activo' => true,
                'bloqueado' => false,
                'intentos_fallidos' => 0
            ]);
            
            // Crear registro de alumno
            $maxIdAlumno = DB::table('alumno')->max('id_alumno') ?? 0;
            DB::table('alumno')->insert([
                'id_alumno' => $persona->id_persona,
                'matricula' => 'A' . date('Y') . str_pad($maxIdAlumno + 1, 5, '0', STR_PAD_LEFT),
                'estatus' => 'Activo',
                'fecha_ingreso' => now()
            ]);
            
            DB::commit();
            
            // Iniciar sesión automáticamente
            Auth::login($usuario);
            
            return redirect()->route('dashboard')->with('success', '¡Registro exitoso! Bienvenido a PIUTTEC');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al registrar: ' . $e->getMessage()])->withInput();
        }
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}