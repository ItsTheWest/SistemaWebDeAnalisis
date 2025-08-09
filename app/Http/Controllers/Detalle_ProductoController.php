<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\producto;
use App\Models\proveedore;
use App\Models\Detalle_Producto;


class Detalle_ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dato1 = producto::all();
        $dato2 = proveedore::all();
        
        return view('Gproveedores', compact('dato1', 'dato2'));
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
        // Verificar si la relación ya existe
        $existeRelacion = Detalle_Producto::where('idProducto', $request->idProducto)
                                          ->where('idProveedor', $request->idProveedor)
                                          ->exists();

        if ($existeRelacion) {
            return redirect()->back()->withErrors(['error' => 'El producto ya está asignado a este proveedor.']);
        }

        $datos = request()->except('_token');
        $datos['Activo'] = "1";

        Detalle_Producto::insert([
            'idProducto' => $request->idProducto,
            'idProveedor' => $request->idProveedor,
        ]);

        return redirect()->to('urlCrudProveedor')->with('success', 'Relación agregada correctamente.');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
