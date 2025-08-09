<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sucursale;

class sucursalecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Inicia la consulta
    $query = Sucursale::where('Activo', '1');

    // Agrega filtros dinámicos si el campo 'search' está presente
    if ($request->filled('search')) {
        $searchTerm = $request->input('search');

        // Se agrupan las condiciones de búsqueda para que se apliquen correctamente con OR
        $query->where(function ($q) use ($searchTerm) {
            $q->where('Nombre', 'like', "%{$searchTerm}%")
            ->orWhere('RIF', 'like', "%{$searchTerm}%")
              ->orWhere('Estado', 'like', "%{$searchTerm}%")
              ->orWhere('Ciudad', 'like', "%{$searchTerm}%")
              ->orWhere('Telefono', 'like', "%{$searchTerm}%");
        });
    }

    // Paginación de los resultados
    $datos = $query->paginate(5);

    // Retornar la vista con los resultados
    return view('Gsucursales', compact('datos'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validar si el RIF ya existe
    $existeRIF = sucursale::where('RIF', $request->RIF)->exists();
    if ($existeRIF) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF ingresado ya está registrado.']);
    }

    // Validar formato del RIF (incluyendo D)
    if (!preg_match('/^[VJGC-D]-\d{8}-\d$/', $request->RIF)) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF debe tener el formato correcto (V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9).']);
    }
    
        // Validar si el correo ya existe
        $existeCorreo = sucursale::where('Correo', $request->Correo)->exists();
        if ($existeCorreo) {
            return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado.']);
        }
    
        // Validar si el teléfono ya existe
        $existeTelefono = sucursale::where('Telefono', $request->Telefono)->exists();
        if ($existeTelefono) {
            return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado.']);
        }
    
        // Insertar la nueva sucursal
        $datos = $request->except('_token');
        $datos['Activo'] = "1";
        sucursale::insert($datos);
    
        return redirect()->route('urlCrudSucursal.index')->with('success', 'Sucursal registrada correctamente.');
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
        $sucursal = sucursale::findOrFail($id);
        return view('edSucursales', compact('sucursal'));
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
    // Validar si el RIF ya existe en otro registro
     // Validar si el RIF ya existe en otro registro
     $existeRIF = sucursale::where('RIF', $request->RIF)
     ->where('idSucursal', '<>', $id) // Excluir el registro actual
     ->exists();
 if ($existeRIF) {
     return redirect()->back()->withErrors(['RIF' => 'El RIF ingresado ya está registrado para otra sucursal.']);
 }

 // Validar formato del RIF (incluyendo D)
 if (!preg_match('/^[VJGC-D]-\d{8}-\d$/', $request->RIF)) {
     return redirect()->back()->withErrors(['RIF' => 'El RIF debe tener el formato correcto (V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9).']);
 }

    // Validar si el correo ya existe en otro registro
    $existeCorreo = sucursale::where('Correo', $request->Correo)
        ->where('idSucursal', '<>', $id) // Excluir el registro actual
        ->exists();
    if ($existeCorreo) {
        return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado para otra sucursal.']);
    }

    // Validar si el teléfono ya existe en otro registro
    $existeTelefono = sucursale::where('Telefono', $request->Telefono)
        ->where('idSucursal', '<>', $id) // Excluir el registro actual
        ->exists();
    if ($existeTelefono) {
        return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado para otra sucursal.']);
    }

    // Actualizar los datos de la sucursal
    $sucursal = sucursale::findOrFail($id);
    $sucursal->update($request->all());

    return redirect()->route('urlCrudSucursal.index')->with('success', 'Sucursal actualizada correctamente.');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        sucursale::where ('idSucursal', $id)->update
        ([
            'Activo' => 0,
        ]);

        return back()->withErrors('success', 'Se borro.');
    }
}
