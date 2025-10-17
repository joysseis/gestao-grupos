<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Colaboradores</h1>
        <a href="{{ route('colaborador.create') }}" class="btn btn-primary">
            Novo Colaborador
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
                        placeholder="Buscar colaborador..."
                        class="form-control"
                    >
                </div>
                <div class="col-md-4">
                    <select wire:model.live="unidadeFilter" class="form-control">
                        <option value="">Todas as Unidades</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->id }}">
                                {{ $unidade->nome_fantasia }}
                            </option>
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
                            <th>Email</th>
                            <th>CPF</th>
                            <th>Unidade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($colaboradores as $colaborador)
                            <tr>
                                <td class="fw-bold">{{ $colaborador->nome }}</td>
                                <td>{{ $colaborador->email }}</td>
                                <td>{{ $colaborador->cpf }}</td>
                                <td>{{ $colaborador->unidade->nome_fantasia }}</td>
                                <td>
                                    <a href="{{ route('colaborador.edit', $colaborador->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Editar
                                    </a>
                                    <button wire:click="confirmDelete({{ $colaborador->id }})"
                                            class="btn btn-sm btn-danger">
                                        Deletar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Nenhum colaborador encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $colaboradores->links() }}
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
                        <p>Tem certeza que deseja excluir este colaborador?</p>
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
