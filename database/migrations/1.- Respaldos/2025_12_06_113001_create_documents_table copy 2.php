<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->longText('Referencia')->nullable();
            $table->unsignedInteger('CodRef')->nullable();
            $table->longText('acuses')->nullable();
            $table->enum('fmaPago', ['CONTADO','CREDITO','SIN COSTO (ENTREGA GRATUITA)','NO INFORMADO'])->nullable();
            $table->integer('TpoTranCompra')->nullable();
            $table->integer('TpoTranVenta')->nullable();
            $table->integer('CdgSIISucur')->nullable();
            $table->unsignedBigInteger('expense_id')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->string('RUTSolicita', 191)->nullable();
            $table->unsignedInteger('customermeter_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('meter_id')->nullable();
            $table->unsignedBigInteger('reading_id')->nullable();
            $table->unsignedBigInteger('agreement_id')->nullable();
            $table->unsignedBigInteger('documentstate_id')->nullable();
            $table->unsignedBigInteger('documentstatu_id')->nullable();
            $table->unsignedBigInteger('typedocument_id')->nullable();
            $table->unsignedBigInteger('typefolio_id')->nullable();
            $table->unsignedBigInteger('applicationstate_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->unsignedInteger('folio')->nullable();
            $table->enum('estado_documento', ['VIGENTE','NO VIGENTE'])->default('VIGENTE');
            $table->enum('condicion_documento', ['PAGADO','PENDIENTE','MOROSO','CONVENIO','ABONO|MOROSO','CONDONADO','ANULADO','ELIMINADO','APLICADA','NO APLICADA'])->nullable();
            $table->integer('exento')->nullable();
            $table->integer('neto')->nullable();
            $table->integer('TasaIVA')->nullable();
            $table->integer('iva')->nullable();
            $table->integer('total')->nullable();
            $table->integer('valor_pagar')->nullable();
            $table->integer('monto_periodo')->nullable();
            $table->integer('lecturaanterior')->nullable();
            $table->integer('lecturaactual')->nullable();
            $table->string('mes_cobro', 191)->nullable();
            $table->string('nota', 191)->nullable();
            $table->date('fecha')->nullable();
            $table->date('fecha_traspaso')->nullable();
            $table->unsignedBigInteger('previoustypedocument_id')->nullable();
            $table->date('fecha_pago')->nullable();
            $table->string('numero_orden', 191)->nullable();
            $table->enum('centro_costo', ['Operaciones','Administracion','Mantencion','Mejoramiento','Varios'])->nullable();
            $table->timestamps(); // created_at y updated_at
            $table->unsignedBigInteger('caf_id')->nullable();
            $table->binary('timbre')->nullable();
            $table->date('fecha_resolucion')->nullable();
            $table->integer('numero_resolucion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
