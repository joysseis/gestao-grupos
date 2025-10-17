<?php

namespace App\Livewire\GrupoEconomico;

use App\Models\GrupoEconomico;
use Livewire\Component;

class Form extends Component
{
    public $grupoId;
    public $nome;
    public $isEdit = false;

    protected $rules = [
        'nome' => 'required|min:3|max:255|unique:grupo_economicos,nome'
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit = true;
            $this->grupoId = $id;
            $grupo = GrupoEconomico::findOrFail($id);
            $this->nome = $grupo->nome;

            $this->rules['nome'] = 'required|min:3|max:255|unique:grupo_economicos,nome,' . $id;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'nome' => $this->nome
        ];

        if ($this->isEdit) {
            $grupo = GrupoEconomico::findOrFail($this->grupoId);
            $grupo->update($data);
            session()->flash('success', 'Grupo econômico atualizado com sucesso!');
        } else {
            GrupoEconomico::create($data);
            session()->flash('success', 'Grupo econômico criado com sucesso!');
        }

        return redirect()->route('grupo-economico.index');
    }

    public function render()
    {
        return view('livewire.grupo-economico.form')
            ->layout('components.layouts.app');
    }
}
