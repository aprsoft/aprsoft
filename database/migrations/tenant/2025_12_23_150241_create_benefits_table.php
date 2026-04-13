<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benefits', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('meter_id');

            $table->enum('tipo_subsidio', [
                'INTERNO',
                'MUNICIPAL',
                'CONVENIO',
                'COMUNAL',
                'OTROS'
            ])->default('INTERNO');

            $table->enum('condicion_subsidio', [
                'MONTO',
                'MTS 3',
                'TOTAL'
            ])->nullable();

            $table->enum('estado_subsidio', ['VIGENTE','NO VIGENTE'])->default('VIGENTE');
            $table->string('detalle')->nullable();
            $table->string('rut')->nullable();
            $table->string('nombres')->nullable();
            $table->string('apellido_paterno')->nullable();
            $table->string('apellido_materno')->nullable();
            $table->unsignedInteger('telefono_fijo')->nullable();
            $table->unsignedInteger('telefono_movil')->nullable();
            $table->integer('monto');
            $table->integer('meses')->nullable();
            $table->integer('saldo_meses')->nullable();
            $table->date('fecha')->nullable();
            $table->timestamps();

            $table->foreign('meter_id')->references('id')->on('meters');

           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benefits');
    }
};
