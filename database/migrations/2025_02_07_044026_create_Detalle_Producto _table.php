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
        Schema::create('Detalle_Producto', function (Blueprint $table) {
            $table->id('idDetalleP');
            $table->unsignedBigInteger('idProducto'); 
            $table->foreign('idProducto')->references('idProducto')->on('productos');
            $table->unsignedBigInteger('idProveedor'); 
            $table->foreign('idProveedor')->references('idProveedor')->on('proveedores');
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
        Schema::dropIfExists('Detalle_Producto');
    }
};
