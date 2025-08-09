<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\sucursale;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class Reporte extends Model
{
    protected $table="reportes";
    protected $primaryKey='idReporte';
    protected $fillable=['Nombre','Descripcion','Dia','Mes','Anio','idSucursal'];
    public $timestamps=true;
    public function sucursales()
    {
        return $this->belongsTo(related: sucursale::class, foreignKey:'idSucursal', ownerKey:'idSucursal');
    }
     use HasFactory;

}

