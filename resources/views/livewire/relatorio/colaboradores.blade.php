<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">📊 Relatório de Colaboradores</h1>
        <div>
            <button wire:click="limparFiltros" class="btn btn-outline-secondary me-2">
                🗑️ Limpar Filtros
            </button>
            <button class="btn btn-success" onclick="exportToExcel()">
                📥 Exportar Excel
            </button>
        </div>
    </div>

    <!-- Card de Filtros -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">🔍 Filtros do Relatório</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Busca Geral -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" wire:model.live="search" class="form-control"
                           placeholder="Nome, email ou CPF...">
                </div>

                <!-- Grupo Econômico -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Grupo Econômico</label>
                    <select wire:model.live="grupo_id" class="form-control">
                        <option value="">Todos os Grupos</option>
                        @foreach($grupos as $grupo)
                            <option value="{{ $grupo->id }}">{{ $grupo->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Bandeira -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bandeira</label>
                    <select wire:model.live="bandeira_id" class="form-control">
                        <option value="">Todas as Bandeiras</option>
                        @foreach($bandeiras as $bandeira)
                            <option value="{{ $bandeira->id }}">{{ $bandeira->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Unidade -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Unidade</label>
                    <select wire:model.live="unidade_id" class="form-control">
                        <option value="">Todas as Unidades</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->id }}">{{ $unidade->nome_fantasia }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Período -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Data de Início</label>
                    <input type="date" wire:model.live="data_inicio" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Data de Fim</label>
                    <input type="date" wire:model.live="data_fim" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Card de Resumo -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-primary text-white">
                        <h4>{{ $totalColaboradores }}</h4>
                        <small>Total de Colaboradores</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-info text-white">
                        <h4>{{ $grupos->count() }}</h4>
                        <small>Grupos Econômicos</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-success text-white">
                        <h4>{{ $bandeiras->count() }}</h4>
                        <small>Bandeiras</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-warning text-dark">
                        <h4>{{ $unidades->count() }}</h4>
                        <small>Unidades</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela de Resultados -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">👥 Colaboradores Encontrados</h5>
            <span class="badge bg-primary">{{ $totalColaboradores }} resultados</span>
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
                            <th>Bandeira</th>
                            <th>Grupo</th>
                            <th>Data Cadastro</th>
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
                                    <span class="badge bg-info">{{ $colaborador->unidade->bandeira->nome }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $colaborador->unidade->bandeira->grupoEconomico->nome }}</span>
                                </td>
                                <td>{{ $colaborador->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Nenhum colaborador encontrado com os filtros aplicados.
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

<button wire:click="exportarExcel" class="btn btn-success" wire:loading.attr="disabled">
    <span wire:loading.remove>📥 Exportar Excel</span>
    <span wire:loading>⏳ Exportando...</span>
</button>
</div>
