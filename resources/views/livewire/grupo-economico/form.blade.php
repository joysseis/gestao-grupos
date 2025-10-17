<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">{{ $isEdit ? 'Editar' : 'Novo' }} Grupo Econômico</h1>
            <a href="{{ route('grupo-economico.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form wire:submit="save">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Grupo Econômico *</label>
                        <input
                            type="text"
                            id="nome"
                            wire:model="nome"
                            class="form-control @error('nome') is-invalid @enderror"
                            placeholder="Digite o nome do grupo econômico"
                        >
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary">
                            {{ $isEdit ? 'Atualizar' : 'Salvar' }}
                        </button>

                        @if($isEdit)
                            <small class="text-muted">
                                Última atualização: {{ \Carbon\Carbon::parse(\App\Models\GrupoEconomico::find($grupoId)->updated_at)->format('d/m/Y H:i') }}
                            </small>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
