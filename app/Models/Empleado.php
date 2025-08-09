<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\sucursale;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class empleado extends Model
{
    protected $table="empleados";
    protected $primaryKey='idEmpleado';
    protected $fillable=['CI','Nombre','Apellido','Codigo_area','Telefono','Correo','Dia','Mes','Anio','Activo','idSucursal'];
    public $timestamps=true;
    public function sucursales()
    {
        return $this->belongsTo(related: sucursale::class, foreignKey:'idSucursal', ownerKey:'idSucursal');
    }
     use HasFactory;

}



