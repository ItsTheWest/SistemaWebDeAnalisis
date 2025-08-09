<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\producto;
use Illuminate\Database\Eloquent\Relations\hasMany;

class categoria extends Model
{
    protected $table="categorias";
    protected $primaryKey='idCategoria';
    protected $fillable=['Nombre','Descripcion','Activo'];
    public $timestamps=true;
    
   public function producto()
   {
    return $this->hasMany(producto::class, 'idProducto', 'idCategoria');
   }
    use HasFactory;
}
