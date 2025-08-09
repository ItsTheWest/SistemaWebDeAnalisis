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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id('idEmpleado');
            $table->integer('CI')->unique();
            $table->string('Nombre', 25);
            $table->string('Apellido', 25);
            $table->integer('Codigo_area');
            $table->string('Telefono');
            $table->string('Correo', 40)->unique();
            $table->integer('Dia');
            $table->integer('Mes');
            $table->integer('Anio');
            $table->tinyInteger('Activo');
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
        Schema::dropIfExists('empleados');
    }
};
