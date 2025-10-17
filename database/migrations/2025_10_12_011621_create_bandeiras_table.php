<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bandeiras', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->foreignId('grupo_economico_id')
                  ->constrained('grupo_economicos') // ← VERIFICAR SE ESTÁ ESCRITO CORRETO
                  ->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bandeiras');
    }
};
