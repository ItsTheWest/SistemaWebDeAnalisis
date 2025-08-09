<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;
use App\Models\producto;
use App\Models\proveedore;

class Detalle_Producto extends Model
{
    use HasFactory;

    protected $table = "detalle_producto";
    protected $primaryKey = 'idDetalleP';
    protected $fillable = ['idProducto', 'idProveedor'];
    public $timestamps = true;

    public function producto()
    {
        return $this->belongsTo(producto::class, 'idProducto',  'idProducto');
    }

    public function proveedore()
    {
        return $this->belongsTo( proveedore::class, 'idProveedor', 'idProveedor');
    }
}
