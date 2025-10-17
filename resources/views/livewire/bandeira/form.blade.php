<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Cabeçalho -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Gerenciar Bandeiras</h2>
            <button wire:click="create()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nova Bandeira
            </button>
        </div>

        <!-- Busca -->
        <div class="mb-6">
            <input type="text" wire:model.live="search" placeholder="Buscar bandeiras..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Tabela -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Nome</th>
                        <th class="py-3 px-4 text-left">Grupo Econômico</th>
                        <th class="py-3 px-4 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bandeiras as $bandeira)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $bandeira->id }}</td>
                        <td class="py-3 px-4">{{ $bandeira->nome }}</td>
                        <td class="py-3 px-4">{{ $bandeira->grupoEconomico->nome }}</td>
                        <td class="py-3 px-4">
                            <button wire:click="edit({{ $bandeira->id }})"
                                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-sm mr-2">
                                Editar
                            </button>
                            <button wire:click="delete({{ $bandeira->id }})"
                                    onclick="return confirm('Tem certeza que deseja excluir esta bandeira?')"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">
                                Excluir
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-4 px-4 text-center text-gray-500">
                            Nenhuma bandeira encontrada.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        <div class="mt-6">
            {{ $bandeiras->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($isOpen)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">
                    {{ $bandeiraId ? 'Editar Bandeira' : 'Nova Bandeira' }}
                </h3>

                <form wire:submit.prevent="store">
                    <div class="space-y-4">
                        <!-- Nome -->
                        <div>
                            <label for="nome" class="block text-sm font-medium text-gray-700">Nome</label>
                            <input type="text" wire:model="nome" id="nome"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('nome') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Grupo Econômico -->
                        <div>
                            <label for="grupo_economico_id" class="block text-sm font-medium text-gray-700">Grupo Econômico</label>
                            <select wire:model="grupo_economico_id" id="grupo_economico_id"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Selecione um grupo econômico</option>
                                @foreach($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">{{ $grupo->nome }}</option>
                                @endforeach
                            </select>
                            @error('grupo_economico_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModal"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ $bandeiraId ? 'Atualizar' : 'Criar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Mensagens Flash -->
    @if (session()->has('message'))
    <div class="fixed bottom-4 right-4 bg-green-500 text-white py-2 px-4 rounded-md shadow-lg">
        {{ session('message') }}
    </div>
    @endif

    @if (session()->has('error'))
    <div class="fixed bottom-4 right-4 bg-red-500 text-white py-2 px-4 rounded-md shadow-lg">
        {{ session('error') }}
    </div>
    @endif
</div>
