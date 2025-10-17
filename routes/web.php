<?php

use App\Livewire\GrupoEconomico\Index;
use App\Livewire\GrupoEconomico\Form;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('grupo-economico.index');
});

Route::get('/grupo-economico', Index::class)->name('grupo-economico.index');
Route::get('/grupo-economico/create', Form::class)->name('grupo-economico.create');
Route::get('/grupo-economico/edit/{id}', Form::class)->name('grupo-economico.edit');


// Rotas para Bandeira
Route::get('/bandeiras', \App\Livewire\Bandeira\Index::class)->name('bandeira.index');
Route::get('/bandeiras/novo', \App\Livewire\Bandeira\Form::class)->name('bandeira.create');
Route::get('/bandeiras/editar/{id}', \App\Livewire\Bandeira\Form::class)->name('bandeira.edit');


// Rotas para Unidade
Route::get('/unidades', \App\Livewire\Unidade\Index::class)->name('unidade.index');
Route::get('/unidades/novo', \App\Livewire\Unidade\Form::class)->name('unidade.create');
Route::get('/unidades/editar/{id}', \App\Livewire\Unidade\Form::class)->name('unidade.edit');


// Rotas para Colaborador
Route::get('/colaboradores', \App\Livewire\Colaborador\Index::class)->name('colaborador.index');
Route::get('/colaboradores/novo', \App\Livewire\Colaborador\Form::class)->name('colaborador.create');
Route::get('/colaboradores/editar/{id}', \App\Livewire\Colaborador\Form::class)->name('colaborador.edit');


// Rotas para Relatórios
Route::get('/relatorios/colaboradores', \App\Livewire\Relatorio\Colaboradores::class)->name('relatorio.colaboradores');
