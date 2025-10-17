<?php

namespace App\Livewire\Unidade;

use App\Models\Unidade;
use App\Models\Bandeira;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;

    public $nome_fantasia;
    public $razao_social;
    public $cnpj;
    public $bandeira_id;
    public $unidadeId;
    public $isOpen = false;
    public $search = '';

    protected $rules = [
        'nome_fantasia' => 'required|string|max:255',
        'razao_social' => 'required|string|max:255',
        'cnpj' => 'required|string|max:18|unique:unidades,cnpj',
        'bandeira_id' => 'required|exists:bandeiras,id'
    ];

    public function render()
    {
        $unidades = Unidade::with('bandeira.grupoEconomico')
            ->when($this->search, function ($query) {
                $query->where('nome_fantasia', 'like', '%' . $this->search . '%')
                      ->orWhere('razao_social', 'like', '%' . $this->search . '%')
                      ->orWhere('cnpj', 'like', '%' . $this->search . '%')
                      ->orWhereHas('bandeira', function ($q) {
                          $q->where('nome', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate(10);

        $bandeiras = Bandeira::with('grupoEconomico')->get();

        return view('livewire.unidade.form', compact('unidades', 'bandeiras'));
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
        $this->nome_fantasia = '';
        $this->razao_social = '';
        $this->cnpj = '';
        $this->bandeira_id = '';
        $this->unidadeId = '';
    }

    public function store()
    {
        $this->validate();

        Unidade::updateOrCreate(['id' => $this->unidadeId], [
            'nome_fantasia' => $this->nome_fantasia,
            'razao_social' => $this->razao_social,
            'cnpj' => $this->cnpj,
            'bandeira_id' => $this->bandeira_id,
        ]);

        session()->flash('message',
            $this->unidadeId ? 'Unidade atualizada com sucesso!' : 'Unidade criada com sucesso!');

        $this->closeModal();
    }

    public function edit($id)
    {
        $unidade = Unidade::findOrFail($id);
        $this->unidadeId = $id;
        $this->nome_fantasia = $unidade->nome_fantasia;
        $this->razao_social = $unidade->razao_social;
        $this->cnpj = $unidade->cnpj;
        $this->bandeira_id = $unidade->bandeira_id;

        $this->openModal();
    }

    public function delete($id)
    {
        $unidade = Unidade::findOrFail($id);

        // Verificar se existem colaboradores vinculados
        if ($unidade->colaboradores()->count() > 0) {
            session()->flash('error', 'Não é possível excluir esta unidade pois existem colaboradores vinculados a ela.');
            return;
        }

        $unidade->delete();
        session()->flash('message', 'Unidade excluída com sucesso!');
    }

    // Regras de validação específicas para update
    public function updatedUnidadeId($value)
    {
        if ($value) {
            $this->rules['cnpj'] = 'required|string|max:18|unique:unidades,cnpj,' . $value;
        }
    }
}
