<?php

namespace App\Livewire\Bandeira;

use App\Models\Bandeira;
use App\Models\GrupoEconomico;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;

    public $nome;
    public $grupo_economico_id;
    public $bandeiraId;
    public $isOpen = false;
    public $search = '';

    protected $rules = [
        'nome' => 'required|string|max:255',
        'grupo_economico_id' => 'required|exists:grupos_economicos,id'
    ];

    public function render()
    {
        $bandeiras = Bandeira::with('grupoEconomico')
            ->when($this->search, function ($query) {
                $query->where('nome', 'like', '%' . $this->search . '%')
                      ->orWhereHas('grupoEconomico', function ($q) {
                          $q->where('nome', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate(10);

        $grupos = GrupoEconomico::all();

        return view('livewire.bandeira.form', compact('bandeiras', 'grupos'));
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->nome = '';
        $this->grupo_economico_id = '';
        $this->bandeiraId = '';
    }

    public function store()
    {
        $this->validate();

        Bandeira::updateOrCreate(['id' => $this->bandeiraId], [
            'nome' => $this->nome,
            'grupo_economico_id' => $this->grupo_economico_id,
        ]);

        session()->flash('message',
            $this->bandeiraId ? 'Bandeira atualizada com sucesso!' : 'Bandeira criada com sucesso!');

        $this->closeModal();
    }

    public function edit($id)
    {
        $bandeira = Bandeira::findOrFail($id);
        $this->bandeiraId = $id;
        $this->nome = $bandeira->nome;
        $this->grupo_economico_id = $bandeira->grupo_economico_id;

        $this->openModal();
    }

    public function delete($id)
    {
        $bandeira = Bandeira::findOrFail($id);

        // Verificar se existem unidades vinculadas
        if ($bandeira->unidades()->count() > 0) {
            session()->flash('error', 'Não é possível excluir esta bandeira pois existem unidades vinculadas a ela.');
            return;
        }

        $bandeira->delete();
        session()->flash('message', 'Bandeira excluída com sucesso!');
    }
}
