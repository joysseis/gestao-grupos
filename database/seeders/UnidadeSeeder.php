<?php

namespace Database\Seeders;

use App\Models\Unidade;
use App\Models\Bandeira;
use Illuminate\Database\Seeder;

class UnidadeSeeder extends Seeder
{
    public function run()
    {
        // Buscar bandeiras existentes
        $bandeiras = Bandeira::all();

        if ($bandeiras->count() == 0) {
            $this->command->error('❌ Nenhuma bandeira encontrada. Execute GrupoEconomicoSeeder primeiro.');
            return;
        }

        // Criar unidades para cada bandeira
        foreach ($bandeiras as $bandeira) {
            Unidade::create([
                'nome_fantasia' => $bandeira->nome . ' - Unidade Centro',
                'razao_social' => $bandeira->nome . ' Centro LTDA',
                'cnpj' => $this->gerarCnpj(),
                'bandeira_id' => $bandeira->id
            ]);

            Unidade::create([
                'nome_fantasia' => $bandeira->nome . ' - Unidade Shopping',
                'razao_social' => $bandeira->nome . ' Shopping LTDA',
                'cnpj' => $this->gerarCnpj(),
                'bandeira_id' => $bandeira->id
            ]);
        }

        $this->command->info('✅ ' . Unidade::count() . ' unidades criadas com sucesso!');
    }

    private function gerarCnpj()
    {
        return rand(10, 99) . '.' . rand(100, 999) . '.' . rand(100, 999) . '/0001-' . rand(10, 99);
    }
}
