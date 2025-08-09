<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Empleado;
use App\Models\Reporte;
use Illuminate\Database\Eloquent\Relations\hasMany;

class sucursale extends Model
{
    protected $table="sucursales";
    protected $primaryKey='idSucursal';
    protected $fillable=['RIF','Nombre','Estado','Ciudad','Codigo_postal', 'Codigo_area','Telefono','Correo','Activo'];
    public $timestamps=true;
    public function empleado()
    {
     return $this->hasMany(Empleado::class, 'idEmpleado', 'idSucursal');
    }
    public function reporte()
    {
     return $this->hasMany(Reporte::class,'idReporte', 'idSucursal');
    }
     use HasFactory;

}
