<?php

namespace App\Livewire\Relatorio;

use App\Models\Colaborador;
use App\Models\Unidade;
use App\Models\Bandeira;
use App\Models\GrupoEconomico;
use Livewire\Component;
use Livewire\WithPagination;

class Colaboradores extends Component
{
    use WithPagination;

    // Filtros
    public $search = '';
    public $grupo_id = '';
    public $bandeira_id = '';
    public $unidade_id = '';
    public $data_inicio = '';
    public $data_fim = '';

    // Dados para filtros
    public $grupos = [];
    public $bandeiras = [];
    public $unidades = [];

public function exportarExcel()
{
    $filters = [
        'search' => $this->search,
        'grupo_id' => $this->grupo_id,
        'bandeira_id' => $this->bandeira_id,
        'unidade_id' => $this->unidade_id,
        'data_inicio' => $this->data_inicio,
        'data_fim' => $this->data_fim,
    ];

    $fileName = 'relatorio_colaboradores_' . date('Y-m-d_H-i') . '.xlsx';

    return \Excel::download(new \App\Exports\ColaboradoresExport($filters), $fileName);
}


    public function mount()
    {
        $this->grupos = GrupoEconomico::orderBy('nome')->get();
        $this->carregarBandeiras();
        $this->carregarUnidades();
    }

    public function carregarBandeiras()
    {
        $this->bandeiras = Bandeira::when($this->grupo_id, function ($query) {
            return $query->where('grupo_economico_id', $this->grupo_id);
        })->orderBy('nome')->get();

        $this->bandeira_id = '';
        $this->unidade_id = '';
        $this->carregarUnidades();
    }

    public function carregarUnidades()
    {
        $this->unidades = Unidade::when($this->bandeira_id, function ($query) {
            return $query->where('bandeira_id', $this->bandeira_id);
        })->orderBy('nome_fantasia')->get();

        $this->unidade_id = '';
    }

    public function updatedGrupoId()
    {
        $this->carregarBandeiras();
    }

    public function updatedBandeiraId()
    {
        $this->carregarUnidades();
    }

    public function limparFiltros()
    {
        $this->reset(['search', 'grupo_id', 'bandeira_id', 'unidade_id', 'data_inicio', 'data_fim']);
        $this->carregarBandeiras();
    }

    public function render()
    {
        $colaboradores = Colaborador::with(['unidade', 'unidade.bandeira', 'unidade.bandeira.grupoEconomico'])
            ->when($this->search, function ($query) {
                return $query->where('nome', 'like', '%' . $this->search . '%')
                           ->orWhere('email', 'like', '%' . $this->search . '%')
                           ->orWhere('cpf', 'like', '%' . $this->search . '%');
            })
            ->when($this->grupo_id, function ($query) {
                return $query->whereHas('unidade.bandeira', function ($q) {
                    $q->where('grupo_economico_id', $this->grupo_id);
                });
            })
            ->when($this->bandeira_id, function ($query) {
                return $query->whereHas('unidade', function ($q) {
                    $q->where('bandeira_id', $this->bandeira_id);
                });
            })
            ->when($this->unidade_id, function ($query) {
                return $query->where('unidade_id', $this->unidade_id);
            })
            ->when($this->data_inicio, function ($query) {
                return $query->whereDate('created_at', '>=', $this->data_inicio);
            })
            ->when($this->data_fim, function ($query) {
                return $query->whereDate('created_at', '<=', $this->data_fim);
            })
            ->orderBy('nome')
            ->paginate(15);

        $totalColaboradores = $colaboradores->total();

        return view('livewire.relatorio.colaboradores', compact('colaboradores', 'totalColaboradores'))
            ->layout('components.layouts.app');
    }
}
