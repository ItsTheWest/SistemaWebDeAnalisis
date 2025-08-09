<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\categoria;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Construye la consulta inicial
    $query = categoria::query()->where('Activo', 1);

    // Agregar filtros dinámicos
    if ($request->filled('search')) {
        $searchTerm = $request->input('search');
        $query->where('Nombre', 'like', "%{$searchTerm}%") // Filtra por nombre
              ->orWhere('idCategoria', 'like', "%{$searchTerm}%") // Filtra por idCategoria
              ->orWhere('Descripcion', 'like', "%{$searchTerm}%"); // Filtra por descripción
    }

    // Paginación de los resultados
    $datos = $query->paginate(5);

    // Retorna la vista con los datos
    return view('Gcategoria', compact('datos'));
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
        $existeNombre = categoria::where('Nombre', $request->Nombre)->exists();
    if ($existeNombre) {
        return redirect()->back()->withErrors(['Nombre' => 'El nombre de la categoría ingresado ya está registrado.']);
    }
        $datos=request()->except('_token');
        $datos['Activo']="1";
        categoria::insert($datos);
        // Recuperar nuevamente todas las categorías después de la inserción
        return redirect()->route('urlCrudCategoria.index');
      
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
        $categoria = Categoria::findOrFail($id);
        return response()->json($categoria);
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
        $categoria = Categoria::findOrFail($id);
    
        // Verificar si el nombre ya existe en otro registro
        $existeNombre = Categoria::where('Nombre', $request->Nombre)
            ->where('idCategoria', '!=', $id) // Excluir el registro actual
            ->exists();
    
        if ($existeNombre) {
            return redirect()->back()->withErrors(['Nombre' => 'El nombre de la categoría ingresado ya se encuentra en uso.']);
        }
    
        // Actualizar el registro
        $categoria->update($request->all());
    
        return redirect()->route('urlCrudCategoria.index')->with('success', 'Categoría actualizada correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        categoria::where ('idCategoria', $id)->update
        ([
            'Activo' => 0,
        ]);

        return back()->withErrors('success', 'Se borro.');
    }
}
