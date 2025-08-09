<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Detalle_Producto;

class proveedore extends Model
{
    protected $table="proveedores";
    protected $primaryKey='idProveedor';
    protected $fillable=['RIF','Nombre','Estado','Ciudad','Codigo_postal', 'Codigo_area','Telefono','Correo','Activo',];
    public $timestamps=true;
    public function detalle_producto()
    {
        return $this->hasMany(Detalle_Producto::class, 'idProveedor', 'idProveedor');
    }
     use HasFactory;
 
    
   
}
