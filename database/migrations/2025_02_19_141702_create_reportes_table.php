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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id('idReporte');
            $table->unsignedBigInteger('idSucursal'); 
            $table->foreign('idSucursal')->references('idSucursal')->on('sucursales');
            $table->string('Nombre', 25);
            $table->text('Descripcion', 50);
            $table->integer('Dia');
            $table->integer('Mes');
            $table->integer('Anio');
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
        Schema::dropIfExists('reportes');
    }
};
