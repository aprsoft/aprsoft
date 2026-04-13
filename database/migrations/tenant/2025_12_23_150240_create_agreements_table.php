<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('meter_id');
            $table->integer('monto');
            $table->integer('saldo');
            $table->integer('cuotas')->nullable();
            $table->integer('saldo_cuotas')->nullable();
            $table->enum('estado_convenio', ['VIGENTE','NO VIGENTE'])->default('VIGENTE');
            $table->enum('condicion_convenio', ['AUTOMATICO','MANUAL'])->nullable();
            $table->timestamps();

            // Índice + FK (equivalente al dump)
            $table->index('meter_id', 'agreements_meter_id_foreign');

            $table->foreign('meter_id')->references('id')->on('meters');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
