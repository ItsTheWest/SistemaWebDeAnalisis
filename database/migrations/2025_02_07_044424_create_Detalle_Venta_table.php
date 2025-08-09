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
        Schema::create('Detalle_Venta', function (Blueprint $table) {
            $table->id('idDetalleV');
            $table->unsignedBigInteger('idVenta'); 
            $table->foreign('idVenta')->references('idVenta')->on('ventas');
            $table->unsignedBigInteger('idProducto'); 
            $table->foreign('idProducto')->references('idProducto')->on('productos');
            $table->unsignedBigInteger('idCategoria'); 
            $table->foreign('idCategoria')->references('idCategoria')->on('categorias');
            $table->unsignedBigInteger('idProveedor'); 
            $table->foreign('idProveedor')->references('idProveedor')->on('proveedores');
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
        Schema::dropIfExists('Detalle_Venta');
    }
};
