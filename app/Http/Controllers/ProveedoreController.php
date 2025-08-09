<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\proveedore;
use App\Models\producto;
use App\Models\Detalle_Producto;

class ProveedoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Inicia la consulta del modelo
    $query = proveedore::where('Activo', 1); // Solo proveedores activos

    // Verifica si hay un término de búsqueda
    if ($request->filled('search')) {
        $searchTerm = $request->input('search');
        $query->where('RIF', 'like', "%{$searchTerm}%")
              ->orWhere('Nombre', 'like', "%{$searchTerm}%")
              ->orWhere('Estado', 'like', "%{$searchTerm}%")
              ->orWhere('Telefono', 'like', "%{$searchTerm}%")
              ->orWhere('Correo', 'like', "%{$searchTerm}%");
    }

    // Paginación de resultados
    $datos = $query->paginate(5);

    // Obtener los productos
    $datos1 = producto::all();

    // Obtener los productos asociados a cada proveedor
    $productosAsociados = Detalle_Producto::all()->groupBy('idProveedor');

    // Retornar la vista con los datos filtrados, los productos y los productos asociados
    return view('Gproveedores', compact('datos', 'datos1', 'productosAsociados'));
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
         // Validar si el nombre ya existe
         $existeNombre = proveedore::where('Nombre', $request->Nombre)->exists();
         if ($existeNombre) {
             return redirect()->back()->withErrors(['Nombre' => 'El nombre del proveedor ingresado ya está registrado.']);
         }
     
         $existeRIF = proveedore::where('RIF', $request->RIF)->exists();
    if ($existeRIF) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF ingresado ya está registrado.']);
    }

    // Validar formato del RIF (incluyendo D)
    if (!preg_match('/^[VJGC-D]-\d{8}-\d$/', $request->RIF)) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF debe tener el formato correcto (V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9).']);
    }

     
         // Validar si el correo ya existe
         $existeCorreo = proveedore::where('Correo', $request->Correo)->exists();
         if ($existeCorreo) {
             return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado.']);
         }
     
         // Validar si el teléfono ya existe
         $existeTelefono = proveedore::where('Telefono', $request->Telefono)->exists();
         if ($existeTelefono) {
             return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado.']);
         }
     
         // Insertar el nuevo proveedor
         $datos = $request->except('_token');
         $datos['Activo'] = "1";
         proveedore::insert($datos);
     
         return redirect()->route('urlCrudProveedor.index')->with('success', 'Proveedor registrado correctamente.');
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
        $proveedor = proveedore::findOrFail($id);
        return view('edProveedor', compact('proveedor'));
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
    // Validar si el nombre ya existe para otro proveedor
    $existeNombre = proveedore::where('Nombre', $request->Nombre)
        ->where('idProveedor', '!=', $id) // Excluir el proveedor actual
        ->exists();
    if ($existeNombre) {
        return redirect()->back()->withErrors(['Nombre' => 'El nombre del proveedor ingresado ya está registrado para otro proveedor.']);
    }

    $existeRIF = proveedore::where('RIF', $request->RIF)
        ->where('idProveedor', '<>', $id) // Excluir el registro actual
        ->exists();
    if ($existeRIF) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF ingresado ya está registrado para otro proveedor.']);
    }

    // Validar formato del RIF (incluyendo D)
    if (!preg_match('/^[VJGC-D]-\d{8}-\d$/', $request->RIF)) {
        return redirect()->back()->withErrors(['RIF' => 'El RIF debe tener el formato correcto (V-12345678-9, J-12345678-9, C-12345678-9, D-12345678-9).']);
    }

    // Validar si el correo ya existe para otro proveedor
    $existeCorreo = proveedore::where('Correo', $request->Correo)
        ->where('idProveedor', '!=', $id) // Excluir el proveedor actual
        ->exists();
    if ($existeCorreo) {
        return redirect()->back()->withErrors(['Correo' => 'El correo ingresado ya está registrado para otro proveedor.']);
    }

    // Validar si el teléfono ya existe para otro proveedor
    $existeTelefono = proveedore::where('Telefono', $request->Telefono)
        ->where('idProveedor', '!=', $id) // Excluir el proveedor actual
        ->exists();
    if ($existeTelefono) {
        return redirect()->back()->withErrors(['Telefono' => 'El teléfono ingresado ya está registrado para otro proveedor.']);
    }

    // Actualizar los datos del proveedor
    $proveedor = proveedore::findOrFail($id);
    $proveedor->update($request->all());

    // Redirigir con éxito
    return redirect()->route('urlCrudProveedor.index')->with('success', 'Proveedor actualizado correctamente.');
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        proveedore::where('idProveedor', $id)->update([
            'Activo' => 0,
        ]);
    
        return back()->with('success', 'Proveedor eliminado correctamente.');
    }
}
