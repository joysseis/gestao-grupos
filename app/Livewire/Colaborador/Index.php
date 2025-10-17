<?php

namespace App\Livewire\Colaborador;

use App\Models\Colaborador;
use App\Models\Unidade;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $unidadeFilter = '';
    public $confirmingDelete = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'unidadeFilter' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingUnidadeFilter()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function delete()
    {
        $colaborador = Colaborador::find($this->confirmingDelete);

        if ($colaborador) {
            $colaborador->delete();
            session()->flash('success', 'Colaborador deletado com sucesso.');
        }

        $this->confirmingDelete = null;
    }

    public function render()
    {
        $colaboradores = Colaborador::with(['unidade', 'unidade.bandeira', 'unidade.bandeira.grupoEconomico'])
            ->when($this->search, function ($query) {
                return $query->where('nome', 'like', '%' . $this->search . '%')
                           ->orWhere('email', 'like', '%' . $this->search . '%')
                           ->orWhere('cpf', 'like', '%' . $this->search . '%');
            })
            ->when($this->unidadeFilter, function ($query) {
                return $query->where('unidade_id', $this->unidadeFilter);
            })
            ->orderBy('nome')
            ->paginate(10);

        $unidades = Unidade::with('bandeira')->orderBy('nome_fantasia')->get();

        return view('livewire.colaborador.index', compact('colaboradores', 'unidades'))
            ->layout('components.layouts.app');
    }
}
