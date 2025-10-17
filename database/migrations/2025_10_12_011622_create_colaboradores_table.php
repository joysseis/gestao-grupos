<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_colaboradores_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('colaboradores', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('email')->unique();
            $table->string('cpf', 14)->unique();
            $table->foreignId('unidade_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('colaboradores');
    }
};
