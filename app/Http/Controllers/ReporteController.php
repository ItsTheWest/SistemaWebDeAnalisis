<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Reporte;
use App\Models\sucursale;
use Carbon\Carbon;

class ReporteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $datos = Reporte::with('sucursales')->get()->map(function ($reporte) {
            $reporte->$fechaCompleta = $reporte->Dia . '-' . $reporte->Mes . '-' . $reporte->Anio;
            return $reporte;
        });
        return view('estadisticas', compact('datos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datos=sucursale::get();
        $datos1=sucursale::with('reporte')->get();
      
        return view('estadisticas',compact('datos','datos1'));
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datos=request()->except('_token','fecha' );

        // Separar la fecha en día, mes y año
        $datos['Anio']=Carbon::parse($request->fecha)->year;
        $datos['Mes']=Carbon::parse($request->fecha)->month;
        $datos['Dia']=Carbon::parse($request->fecha)->day;

        Reporte::insert($datos);
        $datos = Reporte::get();
        return redirect()->route('urlEstadistica.index');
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
