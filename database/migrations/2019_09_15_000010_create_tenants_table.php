<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('rut_emisor',10);
            $table->string('razon_social');
            $table->string('giro_emisor');
            $table->string('direccion_origen');
            $table->string('acteco');
            $table->string('apikey');
            $table->string('url');
            $table->string('url_document_received');
            $table->string('url_document_detail');
            $table->string('codigo_sii_sucursal'); 
            $table->string('comuna_origen');   
            $table->unsignedInteger('region_id');  
            $table->unsignedInteger('province_id');  
            $table->unsignedInteger('commune_id');  
            $table->unsignedInteger('city_id'); 
            $table->unsignedInteger('locality_id');  
            $table->unsignedInteger('sector_id');       
            $table->string('contacto')->nullable(); 
            $table->boolean('hasMeterReread')->default(false);
            $table->timestamps();
            $table->json('data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
