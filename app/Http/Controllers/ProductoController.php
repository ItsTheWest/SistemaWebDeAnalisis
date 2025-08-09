<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\categoria;
use App\Models\producto;
use App\Models\proveedore;
use App\Models\Detalle_Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Solo productos activos y con su categoría relacionada
        $query = producto::with('categoria')->where('Activo', 1);
    
        // Verifica si hay términos de búsqueda en los diferentes campos
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('idProducto', $searchTerm) // Filtra por ID exacto
                  ->orWhere('Nombre', 'like', "%{$searchTerm}%") // Filtra por coincidencia parcial en el nombre
                  ->orWhere('Precio', $searchTerm) // Filtra por precio exacto
                  ->orWhere('Cantidad', $searchTerm) // Filtra por stock exacto
                  ->orWhereHas('categoria', function ($qc) use ($searchTerm) {
                      $qc->where('Nombre', 'like', "%{$searchTerm}%"); // Filtra por el nombre de la categoría
                  });
            });
        }
    
        // Pagina los resultados
        $datos = $query->paginate(5);
    
        // Verifica si se solicita la vista de lista de productos explícitamente
        if ($request->has('view') && $request->view == 'lista') {
            return view('listaproductos', compact('datos'));
        }
    
        // Vista por defecto
        return view('Gproducto', compact('datos'));
    }
    


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dataopc = categoria::get();
   

        // Enviar los datos a la vista
        return view('aproducto', compact('dataopc'));
        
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
    $existeNombre = producto::where('Nombre', $request->Nombre)->exists();
    if ($existeNombre) {
        return redirect()->back()->withErrors(['Nombre' => 'El nombre ingresado ya está registrado para otro producto.']);
    }

     // Validar que el precio no sea menor a 1
     if ($request->Precio < 1) {
        return redirect()->back()->withErrors(['Precio' => 'El precio no puede ser menor a 1.']);
    }

          // Validar que la cantidad mínima no sea mayor o igual que la cantidad total
      if ($request->Cantidad_min >= $request->Cantidad) {
        return redirect()->back()->withErrors(['Cantidad_min' => 'La cantidad mínima no puede ser mayor o igual que la cantidad total.']);
    }

    
    // Validar la imagen
    $request->validate([
        'Imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validación de la imagen
    ]);


    
    // Preparar y guardar los datos
    $datos = $request->except('_token');
    if ($request->hasFile('Imagen')) {
        $file = $request->file('Imagen');
        $filename = 'images/' . time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        $datos['Imagen'] = $filename;
    }
    $datos['Activo'] = "1"; // Marcar como activo por defecto

    // Insertar en la base de datos
    producto::create($datos);

    // Redirigir con éxito
    return redirect()->route('urlCrudProducto.index')->with('success', 'Producto registrado correctamente.');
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
     
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all(); // Obtener todas las categorías
    
        return view('edproducto', compact('producto', 'categorias'));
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
    // Validar si el nombre ya existe para otro producto
    $existeNombre = producto::where('Nombre', $request->Nombre)
        ->where('idProducto', '!=', $id) // Excluir el producto actual
        ->exists();
    if ($existeNombre) {
        return redirect()->back()->withErrors(['Nombre' => 'El nombre ingresado ya está registrado para otro producto.']);
    }

     // Validar que el precio no sea menor a 1
     if ($request->Precio < 1) {
        return redirect()->back()->withErrors(['Precio' => 'El precio no puede ser menor a 1.']);
    }

     // Validar que la cantidad mínima no sea mayor o igual que la cantidad total
     if ($request->Cantidad_min >= $request->Cantidad) {
        return redirect()->back()->withErrors(['Cantidad_min' => 'La cantidad mínima no puede ser mayor o igual que la cantidad total.']);
    }

    

    // Validar la imagen y los campos
    $request->validate([
    'Imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validación de la imagen (opcional)
    'Cantidad' => 'required|integer|min:1', // Validación de la cantidad total
    'Cantidad_min' => 'required|integer|min:1', // Validación de la cantidad mínima
    ]);
    
   
    // Preparar los datos para la actualización
    $producto = producto::findOrFail($id);
    $datos = $request->except('_token', '_method');

    if ($request->hasFile('Imagen')) {
    $file = $request->file('Imagen');
    $filename = 'images/' . time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('images'), $filename);
    $datos['Imagen'] = $filename;
    }

    // Actualizar el producto en la base de datos
    $producto->update($datos);

    // Redirigir con éxito
    return redirect()->route('urlCrudProducto.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        producto::where ('idProducto', $id)->update
        ([
            'Activo' => 0,
        ]);
        return back()->withErrors('success', 'Se borro.');
    }
}
