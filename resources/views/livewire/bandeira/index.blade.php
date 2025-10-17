<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Bandeiras</h1>
        <a href="{{ route('bandeira.create') }}" class="btn btn-primary">
            Nova Bandeira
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
                <div class="col-md-4">
                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="Buscar bandeira..."
                        class="form-control"
                    >
                </div>
                <div class="col-md-4">
                    <select wire:model.live="grupoFilter" class="form-control">
                        <option value="">Todos os Grupos</option>
                        @foreach($grupos as $grupo)
                            <option value="{{ $grupo->id }}">{{ $grupo->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome</th>
                            <th>Grupo Econômico</th>
                            <th>Unidades</th>
                            <th>Criado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bandeiras as $bandeira)
                            <tr>
                                <td class="fw-bold">{{ $bandeira->nome }}</td>
                                <td>{{ $bandeira->grupoEconomico->nome }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $bandeira->unidades_count }} unidades
                                    </span>
                                </td>
                                <td>{{ $bandeira->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('bandeira.edit', $bandeira->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Editar
                                    </a>
                                    <button wire:click="confirmDelete({{ $bandeira->id }})"
                                            class="btn btn-sm btn-danger">
                                        Deletar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Nenhuma bandeira encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $bandeiras->links() }}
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
                        <p>Tem certeza que deseja excluir esta bandeira?</p>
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
