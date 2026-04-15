<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Persona;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with(['persona', 'rol'])->get();
        return view('admin.users.index', compact('usuarios'));
    }
    
    public function create()
    {
        $roles = Rol::all();
        return view('admin.users.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'curp' => 'required|string|max:18|unique:persona,curp',
            'correo_institucional' => 'required|email|unique:persona,correo_institucional',
            'telefono' => 'nullable|string|max:15',
            'username' => 'required|string|unique:usuario,username',
            'password' => 'required|string|min:6',
            'id_rol' => 'required|exists:rol,id_rol'
        ]);
        
        DB::beginTransaction();
        
        try {
            $maxIdPersona = Persona::max('id_persona') ?? 0;
            $maxIdUsuario = Usuario::max('id_usuario') ?? 0;
            
            $persona = Persona::create([
                'id_persona' => $maxIdPersona + 1,
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'curp' => $request->curp,
                'correo_institucional' => $request->correo_institucional,
                'telefono' => $request->telefono,
                'activo' => true
            ]);
            
            $usuario = Usuario::create([
                'id_usuario' => $maxIdUsuario + 1,
                'username' => $request->username,
                'password_hash' => Hash::make($request->password),
                'id_persona' => $persona->id_persona,
                'id_rol' => $request->id_rol,
                'activo' => true,
                'bloqueado' => false,
                'intentos_fallidos' => 0
            ]);
            
            // Si el rol es Alumno, crear registro en alumno
            $rol = Rol::find($request->id_rol);
            if ($rol && $rol->nombre_rol === 'Alumno') {
                $maxIdAlumno = DB::table('alumno')->max('id_alumno') ?? 0;
                DB::table('alumno')->insert([
                    'id_alumno' => $persona->id_persona,
                    'matricula' => 'A' . date('Y') . str_pad($maxIdAlumno + 1, 5, '0', STR_PAD_LEFT),
                    'estatus' => 'Activo',
                    'fecha_ingreso' => now()
                ]);
            }
            
            // Si el rol es Docente, crear registro en docente
            if ($rol && $rol->nombre_rol === 'Docente') {
                DB::table('docente')->insert([
                    'id_docente' => $persona->id_persona,
                    'puesto' => 'Profesor'
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Usuario creado exitosamente');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al crear usuario: ' . $e->getMessage()])->withInput();
        }
    }
    
    public function edit($id)
    {
        $usuario = Usuario::with('persona')->findOrFail($id);
        $roles = Rol::all();
        return view('admin.users.edit', compact('usuario', 'roles'));
    }
    
    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'correo_institucional' => 'required|email|unique:persona,correo_institucional,' . $usuario->id_persona . ',id_persona',
            'telefono' => 'nullable|string|max:15',
            'id_rol' => 'required|exists:rol,id_rol',
            'password' => 'nullable|string|min:6'
        ]);
        
        DB::beginTransaction();
        
        try {
            $usuario->persona->update([
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'correo_institucional' => $request->correo_institucional,
                'telefono' => $request->telefono
            ]);
            
            $usuarioData = ['id_rol' => $request->id_rol];
            if ($request->filled('password')) {
                $usuarioData['password_hash'] = Hash::make($request->password);
            }
            $usuario->update($usuarioData);
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Usuario actualizado exitosamente');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()])->withInput();
        }
    }
    
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $usuario->persona->delete();
            $usuario->delete();
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Usuario eliminado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar usuario');
        }
    }
    
    public function toggleStatus($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->activo = !$usuario->activo;
        $usuario->save();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Estado del usuario cambiado exitosamente');
    }
    
    public function block($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->bloqueado = !$usuario->bloqueado;
        $usuario->save();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario bloqueado/desbloqueado exitosamente');
    }
}