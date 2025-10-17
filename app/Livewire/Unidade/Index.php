<?php

namespace App\Livewire\Unidade;

use App\Models\Unidade;
use App\Models\Bandeira;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $bandeiraFilter = '';
    public $confirmingDelete = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'bandeiraFilter' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingBandeiraFilter()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function delete()
    {
        $unidade = Unidade::find($this->confirmingDelete);

        if ($unidade) {
            $unidade->delete();
            session()->flash('success', 'Unidade deletada com sucesso.');
        }

        $this->confirmingDelete = null;
    }

    public function render()
    {
        $unidades = Unidade::with(['bandeira', 'bandeira.grupoEconomico', 'colaboradores'])
            ->withCount('colaboradores')
            ->when($this->search, function ($query) {
                return $query->where('nome_fantasia', 'like', '%' . $this->search . '%')
                           ->orWhere('razao_social', 'like', '%' . $this->search . '%')
                           ->orWhere('cnpj', 'like', '%' . $this->search . '%');
            })
            ->when($this->bandeiraFilter, function ($query) {
                return $query->where('bandeira_id', $this->bandeiraFilter);
            })
            ->orderBy('nome_fantasia')
            ->paginate(10);

        $bandeiras = Bandeira::with('grupoEconomico')->orderBy('nome')->get();

        return view('livewire.unidade.index', compact('unidades', 'bandeiras'))
            ->layout('components.layouts.app');
    }
}
