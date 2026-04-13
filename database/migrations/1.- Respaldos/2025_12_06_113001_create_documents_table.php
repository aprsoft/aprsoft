<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('role')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('typedocument_id')->nullable();
            $table->unsignedInteger('folio')->nullable();
            $table->timestamps();

            // Foreign key opcional
            $table->foreign('typedocument_id')
                  ->references('id')
                  ->on('typedocuments')
                  ->onDelete('set null'); // si se borra el tipo, poner null
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
