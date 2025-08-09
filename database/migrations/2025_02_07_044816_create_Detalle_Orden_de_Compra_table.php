<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Detalle_Orden_de_Compra', function (Blueprint $table) {
            $table->id('idDetalleO');
            $table->unsignedBigInteger('idProducto');
            $table->foreign('idProducto', 'fk_producto')->references('idProducto')->on('productos');
            $table->unsignedBigInteger('idCategoria');
            $table->foreign('idCategoria', 'fk_categoria')->references('idCategoria')->on('categorias');
            $table->unsignedBigInteger('idProveedor');
            $table->foreign('idProveedor', 'fk_proveedor')->references('idProveedor')->on('proveedores');
            $table->unsignedBigInteger('idOrdenDeCompra');
            $table->foreign('idOrdenDeCompra', 'fk_orden_de_compra')->references('idOrdenDeCompra')->on('orden_de_compras');
            $table->unsignedBigInteger('idSucursal');
            $table->foreign('idSucursal', 'fk_sucursal')->references('idSucursal')->on('sucursales');
            $table->integer('Cantidad');
            $table->decimal('Precio', 8, 2);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Detalle_Orden_de_Compra');
    }
};
