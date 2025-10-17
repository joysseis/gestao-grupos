<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimpleSeeder extends Seeder
{
    public function run()
    {
        // Inserir diretamente via DB para evitar problemas de Model
        DB::table('grupo_economicos')->insert([
            ['nome' => 'Grupo Varejo Forte', 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Grupo Alimentação SA', 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Grupo Fashion Brasil', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Buscar IDs dos grupos criados
        $grupo1 = DB::table('grupo_economicos')->where('nome', 'Grupo Varejo Forte')->first()->id;
        $grupo2 = DB::table('grupo_economicos')->where('nome', 'Grupo Alimentação SA')->first()->id;
        $grupo3 = DB::table('grupo_economicos')->where('nome', 'Grupo Fashion Brasil')->first()->id;

        // Inserir bandeiras
        DB::table('bandeiras')->insert([
            ['nome' => 'Super Mercado Total', 'grupo_economico_id' => $grupo1, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Hiper Atacado', 'grupo_economico_id' => $grupo1, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Restaurante Sabor & Arte', 'grupo_economico_id' => $grupo2, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Loja Elegante', 'grupo_economico_id' => $grupo3, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Outlet Popular', 'grupo_economico_id' => $grupo3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        echo "✅ Dados criados com sucesso!\n";
    }
}
