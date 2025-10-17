<?php

namespace App\Exports;

use App\Models\Colaborador;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ColaboradoresExport implements FromCollection, WithHeadings, WithMapping
{
    public $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Colaborador::with(['unidade', 'unidade.bandeira', 'unidade.bandeira.grupoEconomico']);

        if (!empty($this->filters['search'])) {
            $query->where(function($q) {
                $q->where('nome', 'like', '%' . $this->filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $this->filters['search'] . '%')
                  ->orWhere('cpf', 'like', '%' . $this->filters['search'] . '%');
            });
        }

        if (!empty($this->filters['grupo_id'])) {
            $query->whereHas('unidade.bandeira', function($q) {
                $q->where('grupo_economico_id', $this->filters['grupo_id']);
            });
        }

        if (!empty($this->filters['bandeira_id'])) {
            $query->whereHas('unidade', function($q) {
                $q->where('bandeira_id', $this->filters['bandeira_id']);
            });
        }

        if (!empty($this->filters['unidade_id'])) {
            $query->where('unidade_id', $this->filters['unidade_id']);
        }

        if (!empty($this->filters['data_inicio'])) {
            $query->whereDate('created_at', '>=', $this->filters['data_inicio']);
        }

        if (!empty($this->filters['data_fim'])) {
            $query->whereDate('created_at', '<=', $this->filters['data_fim']);
        }

        return $query->orderBy('nome')->get();
    }

    public function headings(): array
    {
        return [
            'Nome',
            'Email',
            'CPF',
            'Unidade',
            'Bandeira',
            'Grupo Econômico',
            'Data de Cadastro'
        ];
    }

    public function map($colaborador): array
    {
        return [
            $colaborador->nome,
            $colaborador->email,
            $colaborador->cpf,
            $colaborador->unidade->nome_fantasia ?? 'N/A',
            $colaborador->unidade->bandeira->nome ?? 'N/A',
            $colaborador->unidade->bandeira->grupoEconomico->nome ?? 'N/A',
            $colaborador->created_at->format('d/m/Y H:i')
        ];
    }
}
