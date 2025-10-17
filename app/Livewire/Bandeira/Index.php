<?php

namespace App\Livewire\Bandeira;

use App\Models\Bandeira;
use App\Models\GrupoEconomico;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $grupoFilter = '';
    public $confirmingDelete = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'grupoFilter' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingGrupoFilter()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function delete()
    {
        $bandeira = Bandeira::find($this->confirmingDelete);

        if ($bandeira) {
            $bandeira->delete();
            session()->flash('success', 'Bandeira deletada com sucesso.');
        }

        $this->confirmingDelete = null;
    }

    public function render()
    {
        $bandeiras = Bandeira::with(['grupoEconomico', 'unidades'])
            ->withCount('unidades')
            ->when($this->search, function ($query) {
                return $query->where('nome', 'like', '%' . $this->search . '%');
            })
            ->when($this->grupoFilter, function ($query) {
                return $query->where('grupo_economico_id', $this->grupoFilter);
            })
            ->orderBy('nome')
            ->paginate(10);

        $grupos = GrupoEconomico::orderBy('nome')->get();

        return view('livewire.bandeira.index', compact('bandeiras', 'grupos'))
            ->layout('components.layouts.app');
    }
}
