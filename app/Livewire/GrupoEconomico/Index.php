<?php

namespace App\Livewire\GrupoEconomico;

use App\Models\GrupoEconomico;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDelete = null;

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function delete()
    {
        $grupo = GrupoEconomico::find($this->confirmingDelete);

        if ($grupo) {
            $grupo->delete();
            session()->flash('success', 'Grupo econômico deletado com sucesso.');
        }

        $this->confirmingDelete = null;
    }

    public function render()
    {
        $grupos = GrupoEconomico::withCount('bandeiras')
            ->when($this->search, function ($query) {
                return $query->where('nome', 'like', '%' . $this->search . '%');
            })
            ->orderBy('nome')
            ->paginate(10);

        return view('livewire.grupo-economico.index', compact('grupos'))
            ->layout('components.layouts.app');
    }
}
