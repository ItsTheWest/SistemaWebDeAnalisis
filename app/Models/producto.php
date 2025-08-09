<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;
use App\Models\categoria;
use App\Models\Detalle_Producto;

class producto extends Model
{
    protected $table="productos";
    protected $primaryKey='idProducto';
    protected $fillable=['Nombre','Precio','Descripcion','Cantidad','Cantidad_min','Imagen','Activo','idCategoria'];
    public $timestamps=true;
    public function categoria()
    {
        return $this->belongsTo(categoria::class, 'idCategoria', 'idCategoria');
    }
    
    public function detalle_producto()
{
    return $this->hasMany(Detalle_Producto::class, 'idProducto', 'idProducto');
}
    
    use HasFactory;
}
