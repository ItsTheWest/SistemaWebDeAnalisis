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
        Schema::create('orden_de_compras', function (Blueprint $table) {
            $table->id('idOrdenDeCompra');
            $table->integer('Dia');
            $table->integer('Mes');
            $table->integer('Anio');
            $table->string('Forma_De_Pago', 25);
            $table->longText('Descripcion');
            $table->unsignedBigInteger('idSucursal'); 
            $table->foreign('idSucursal')->references('idSucursal')->on('sucursales');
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
        Schema::dropIfExists('orden_de_compras');
    }
};
