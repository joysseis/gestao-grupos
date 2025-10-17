<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Grupos Econômicos</h1>
        <a href="{{ route('grupo-economico.create') }}" class="btn btn-primary">
            Novo Grupo Econômico
        </a>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="Buscar grupo econômico..."
                        class="form-control"
                    >
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome</th>
                            <th>Bandeiras</th>
                            <th>Criado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($grupos as $grupo)
                            <tr>
                                <td class="fw-bold">{{ $grupo->nome }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $grupo->bandeiras_count }} bandeiras
                                    </span>
                                </td>
                                <td>{{ $grupo->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('grupo-economico.edit', $grupo->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Editar
                                    </a>
                                    <button wire:click="confirmDelete({{ $grupo->id }})"
                                            class="btn btn-sm btn-danger">
                                        Deletar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Nenhum grupo econômico encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $grupos->links() }}
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    @if ($confirmingDelete)
        <div class="modal fade show" style="display: block; background-color: rgba(0,0,0,0.5)">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar Exclusão</h5>
                    </div>
                    <div class="modal-body">
                        <p>Tem certeza que deseja excluir este grupo econômico?</p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="delete" class="btn btn-danger">Excluir</button>
                        <button wire:click="confirmingDelete = null" class="btn btn-secondary">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    
</div>
