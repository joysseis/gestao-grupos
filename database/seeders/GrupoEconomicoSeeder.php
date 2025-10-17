<?php

namespace Database\Seeders;

use App\Models\GrupoEconomico;
use App\Models\Bandeira;
use App\Models\Unidade;
use App\Models\Colaborador;
use Illuminate\Database\Seeder;

class GrupoEconomicoSeeder extends Seeder
{
    public function run()
    {
        // Grupo 1
        $grupo1 = GrupoEconomico::create(['nome' => 'Grupo Varejo Forte']);
        $bandeira1 = Bandeira::create(['nome' => 'Super Mercado Total', 'grupo_economico_id' => $grupo1->id]);
        $bandeira2 = Bandeira::create(['nome' => 'Hiper Atacado', 'grupo_economico_id' => $grupo1->id]);

        // Grupo 2
        $grupo2 = GrupoEconomico::create(['nome' => 'Grupo Alimentação SA']);
        $bandeira3 = Bandeira::create(['nome' => 'Restaurante Sabor & Arte', 'grupo_economico_id' => $grupo2->id]);

        // Grupo 3
        $grupo3 = GrupoEconomico::create(['nome' => 'Grupo Fashion Brasil']);
        $bandeira4 = Bandeira::create(['nome' => 'Loja Elegante', 'grupo_economico_id' => $grupo3->id]);
        $bandeira5 = Bandeira::create(['nome' => 'Outlet Popular', 'grupo_economico_id' => $grupo3->id]);

        // Unidades
        $unidade1 = Unidade::create([
            'nome_fantasia' => 'Super Total Centro',
            'razao_social' => 'Super Total Centro LTDA',
            'cnpj' => '12.345.678/0001-90',
            'bandeira_id' => $bandeira1->id
        ]);

        $unidade2 = Unidade::create([
            'nome_fantasia' => 'Hiper Atacado Norte',
            'razao_social' => 'Hiper Atacado Norte LTDA',
            'cnpj' => '23.456.789/0001-91',
            'bandeira_id' => $bandeira2->id
        ]);

        // Colaboradores
        Colaborador::create([
            'nome' => 'João Silva',
            'email' => 'joao.silva@empresa.com',
            'cpf' => '123.456.789-00',
            'unidade_id' => $unidade1->id
        ]);

        Colaborador::create([
            'nome' => 'Maria Santos',
            'email' => 'maria.santos@empresa.com',
            'cpf' => '987.654.321-00',
            'unidade_id' => $unidade2->id
        ]);

        echo "✅ Dados criados com sucesso!\n";
    }
}
