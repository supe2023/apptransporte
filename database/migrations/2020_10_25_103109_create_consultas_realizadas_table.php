<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultasRealizadasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultas_realizadas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('liquidacion_id')->nullable();
            $table->string('placa')->nullable();            
            $table->string('id_deposito')->nullable();
            $table->dateTime('fecha_hora',0);
            $table->integer('user_id');
            $table->string('ip');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('consultas_realizadas');
    }
}
