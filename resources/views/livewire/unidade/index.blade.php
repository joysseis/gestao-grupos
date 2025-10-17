<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Unidades</h1>
        <a href="{{ route('unidade.create') }}" class="btn btn-primary">
            Nova Unidade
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
                        placeholder="Buscar unidade..."
                        class="form-control"
                    >
                </div>
                <div class="col-md-4">
                    <select wire:model.live="bandeiraFilter" class="form-control">
                        <option value="">Todas as Bandeiras</option>
                        @foreach($bandeiras as $bandeira)
                            <option value="{{ $bandeira->id }}">
                                {{ $bandeira->nome }} ({{ $bandeira->grupoEconomico->nome }})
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
                            <th>Nome Fantasia</th>
                            <th>Razão Social</th>
                            <th>CNPJ</th>
                            <th>Bandeira</th>
                            <th>Colaboradores</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($unidades as $unidade)
                            <tr>
                                <td class="fw-bold">{{ $unidade->nome_fantasia }}</td>
                                <td>{{ $unidade->razao_social }}</td>
                                <td>{{ $unidade->cnpj }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $unidade->bandeira->nome }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $unidade->colaboradores_count }} colaboradores
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('unidade.edit', $unidade->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Editar
                                    </a>
                                    <button wire:click="confirmDelete({{ $unidade->id }})"
                                            class="btn btn-sm btn-danger">
                                        Deletar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhuma unidade encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $unidades->links() }}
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
                        <p>Tem certeza que deseja excluir esta unidade?</p>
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
