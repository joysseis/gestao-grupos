<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_unidades_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('nome_fantasia', 255);
            $table->string('razao_social', 255);
            $table->string('cnpj', 18)->unique();
            $table->foreignId('bandeira_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('unidades');
    }
};
