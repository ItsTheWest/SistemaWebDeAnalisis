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
        Schema::create('sucursales', function (Blueprint $table) {
            $table->id('idSucursal');
            $table->string('RIF', 12)->unique();
            $table->string('Nombre', 25);
            $table->string('Estado', 25);
            $table->string('Ciudad', 25);
            $table->integer('Codigo_postal');
            $table->integer('Codigo_area');
            $table->string('Telefono');
            $table->string('Correo', 40,)->unique();
            $table->tinyInteger('Activo');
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
        Schema::dropIfExists('sucursales');
    }
};
