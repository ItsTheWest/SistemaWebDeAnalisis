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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('idVenta');
            $table->integer('Dia');
            $table->integer('Mes');
            $table->integer('Anio');
            $table->string('Forma_De_Pago', 25);
            $table->unsignedBigInteger('idEmpleado'); 
            $table->foreign('idEmpleado')->references('idEmpleado')->on('empleados');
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
        Schema::dropIfExists('ventas');
    }
};
