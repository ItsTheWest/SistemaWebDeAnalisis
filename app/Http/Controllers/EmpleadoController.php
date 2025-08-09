<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\sucursale;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //Obtener el usuario autenticado
        $user = Auth::user();
        $empleado = $user->empleado;

        // Construye la consulta inicial
        $query = Empleado::with('sucursales')->where('Activo', 1);; // Relación con sucursales
        // Filtros dinámicos según los datos ingresados en la barra de búsqueda
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('CI', 'like', "%{$searchTerm}%")
                  ->orWhere('Nombre', 'like', "%{$searchTerm}%")
                  ->orWhere('Correo', 'like', "%{$searchTerm}%")
                  ->orWhere('Telefono', 'like', "%{$searchTerm}%");
        }
    
        // Paginar los resultados
        $datos = $query->paginate(5);
    
        // Retornar vista con los datos
        return view('Gempleados', compact('datos'));
    }
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datos=sucursale::get();
        return view('aEmpleado',compact('datos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        // Validar que la contraseña y la confirmación de la contraseña coincidan
        if ($request->password !== $request->confirm_password) {
            return redirect()->back()->withErrors(['confirm_password' => 'Las contraseñas no coinciden.']);
        }

// Validar si la cédula ya existe
$existeCI = Empleado::where('CI', $request->CI)->exists();
if ($existeCI) {
    return redirect()->back()->withErrors(['CI' => 'La cédula ingresada ya está registrada.']);
}


$existeCorreo = User::where('email', $request->Correo)->exists();
if ($existeCorreo) {
    return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado.']);
}

$existeTelefono = Empleado::where('Telefono', $request->Telefono)->exists();
    if ($existeTelefono) {
        return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado.']);
    }
        // Crear el usuario primero
        $user = User::create([
            'name' => $request->Nombre . ' ' . $request->Apellido,
            'email' => $request->Correo,
            'password' => Hash::make($request->password),
            'role' => $request->input('role', 'user'), // Asegurarse de proporcionar un valor para Rol
            'updated_at' => now(),
            'created_at' => now(),
            'secret_answer' => $request->secret_answer,
        ]);


        

        // Obtener los datos del formulario, excepto los campos no necesarios
        $datos = $request->except('_token', 'fecha', 'password', 'confirm_password', 'role', 'secret_answer');
        // Separar la fecha en día, mes y año
        $datos['Anio'] = Carbon::parse($request->fecha)->year;
        $datos['Mes'] = Carbon::parse($request->fecha)->month;
        $datos['Dia'] = Carbon::parse($request->fecha)->day;

        // Agregar el campo 'Activo'
        $datos['Activo'] = "1";

        // Insertar los datos en la base de datos
        Empleado::insert($datos);

        // Redirigir a la ruta de índice de empleados
        return redirect()->route('urlCrudEmpleado.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        $sucursales = Sucursale::all(); // Obtener todas las sucursales
    
        return view('edEmpleado', compact('empleado', 'sucursales'));
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $existeCorreo = User::where('email', $request->Correo)
        ->where('id', '<>', $id)
        ->exists();
    if ($existeCorreo) {
        return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado para otro usuario.']);
    }

    // Validar si el teléfono ya existe en otro registro
    $existeTelefono = Empleado::where('Telefono', $request->Telefono)
        ->where('idEmpleado', '<>', $id)
        ->exists();
    if ($existeTelefono) {
        return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado para otro empleado.']);
    }
        $empleado = Empleado::findOrFail($id);

        // Validar los datos del formulario
        $request->validate([
            'Correo' => 'required|email',
            // Agrega otras validaciones según sea necesario
        ]);

        // Actualizar los datos del empleado
        $empleado->update($request->all());

        // Actualizar el correo del usuario asociado
        $user = User::find($empleado->user_id);
        if ($user) {
            $user->email = $request->input('Correo');
            $user->save();
        }
        
        return redirect()->route('urlCrudEmpleado.index')->with('success', 'Empleado actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Empleado::where ('idEmpleado', $id)->update
        ([
            'Activo' => 0,
        ]);

        return back()->withErrors('success', 'Se borro.');
    }
}
