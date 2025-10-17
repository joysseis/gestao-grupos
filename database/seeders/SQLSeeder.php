<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SQLSeeder extends Seeder
{
    public function run()
    {
        // Desativar foreign keys temporariamente
        DB::statement('PRAGMA foreign_keys = OFF;');

        // Limpar tabelas
        DB::table('bandeiras')->delete();
        DB::table('grupo_economicos')->delete();

        // Inserir grupos
        DB::table('grupo_economicos')->insert([
            ['id' => 1, 'nome' => 'Grupo Varejo Forte', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nome' => 'Grupo Alimentação SA', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nome' => 'Grupo Fashion Brasil', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Inserir bandeiras
        DB::table('bandeiras')->insert([
            ['nome' => 'Super Mercado Total', 'grupo_economico_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Hiper Atacado', 'grupo_economico_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Restaurante Sabor & Arte', 'grupo_economico_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Loja Elegante', 'grupo_economico_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Outlet Popular', 'grupo_economico_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Reativar foreign keys
        DB::statement('PRAGMA foreign_keys = ON;');

        echo "✅ Dados criados com sucesso via SQL direto!\n";
    }
}
