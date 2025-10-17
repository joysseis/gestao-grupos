<?php

namespace App\Livewire\Colaborador;

use App\Models\Colaborador;
use App\Models\Unidade;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;

    public $nome;
    public $email;
    public $cpf;
    public $unidade_id;
    public $colaboradorId;
    public $isOpen = false;
    public $search = '';

    protected $rules = [
        'nome' => 'required|string|max:255',
        'email' => 'required|email|unique:colaboradores,email',
        'cpf' => 'required|string|max:14|unique:colaboradores,cpf',
        'unidade_id' => 'required|exists:unidades,id'
    ];

    public function render()
    {
        $colaboradores = Colaborador::with('unidade.bandeira.grupoEconomico')
            ->when($this->search, function ($query) {
                $query->where('nome', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('cpf', 'like', '%' . $this->search . '%')
                      ->orWhereHas('unidade', function ($q) {
                          $q->where('nome_fantasia', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate(10);

        $unidades = Unidade::with('bandeira')->get();

        return view('livewire.colaborador.form', compact('colaboradores', 'unidades'));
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
        $this->email = '';
        $this->cpf = '';
        $this->unidade_id = '';
        $this->colaboradorId = '';
    }

    public function store()
    {
        $this->validate();

        Colaborador::updateOrCreate(['id' => $this->colaboradorId], [
            'nome' => $this->nome,
            'email' => $this->email,
            'cpf' => $this->cpf,
            'unidade_id' => $this->unidade_id,
        ]);

        session()->flash('message',
            $this->colaboradorId ? 'Colaborador atualizado com sucesso!' : 'Colaborador criado com sucesso!');

        $this->closeModal();
    }

    public function edit($id)
    {
        $colaborador = Colaborador::findOrFail($id);
        $this->colaboradorId = $id;
        $this->nome = $colaborador->nome;
        $this->email = $colaborador->email;
        $this->cpf = $colaborador->cpf;
        $this->unidade_id = $colaborador->unidade_id;

        $this->openModal();
    }

    public function delete($id)
    {
        $colaborador = Colaborador::findOrFail($id);
        $colaborador->delete();
        session()->flash('message', 'Colaborador excluído com sucesso!');
    }

    // Regras de validação específicas para update
    public function updatedColaboradorId($value)
    {
        if ($value) {
            $this->rules['email'] = 'required|email|unique:colaboradores,email,' . $value;
            $this->rules['cpf'] = 'required|string|max:14|unique:colaboradores,cpf,' . $value;
        }
    }
}
