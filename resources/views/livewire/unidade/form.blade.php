<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Cabeçalho -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Gerenciar Unidades</h2>
            <button wire:click="create()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nova Unidade
            </button>
        </div>

        <!-- Busca -->
        <div class="mb-6">
            <input type="text" wire:model.live="search" placeholder="Buscar unidades..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Tabela -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Nome Fantasia</th>
                        <th class="py-3 px-4 text-left">Razão Social</th>
                        <th class="py-3 px-4 text-left">CNPJ</th>
                        <th class="py-3 px-4 text-left">Bandeira</th>
                        <th class="py-3 px-4 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($unidades as $unidade)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $unidade->id }}</td>
                        <td class="py-3 px-4">{{ $unidade->nome_fantasia }}</td>
                        <td class="py-3 px-4">{{ $unidade->razao_social }}</td>
                        <td class="py-3 px-4">{{ $unidade->cnpj }}</td>
                        <td class="py-3 px-4">{{ $unidade->bandeira->nome }}</td>
                        <td class="py-3 px-4">
                            <button wire:click="edit({{ $unidade->id }})"
                                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-sm mr-2">
                                Editar
                            </button>
                            <button wire:click="delete({{ $unidade->id }})"
                                    onclick="return confirm('Tem certeza que deseja excluir esta unidade?')"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">
                                Excluir
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 px-4 text-center text-gray-500">
                            Nenhuma unidade encontrada.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        <div class="mt-6">
            {{ $unidades->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($isOpen)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">
                    {{ $unidadeId ? 'Editar Unidade' : 'Nova Unidade' }}
                </h3>

                <form wire:submit.prevent="store">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nome Fantasia -->
                        <div>
                            <label for="nome_fantasia" class="block text-sm font-medium text-gray-700">Nome Fantasia</label>
                            <input type="text" wire:model="nome_fantasia" id="nome_fantasia"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('nome_fantasia') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Razão Social -->
                        <div>
                            <label for="razao_social" class="block text-sm font-medium text-gray-700">Razão Social</label>
                            <input type="text" wire:model="razao_social" id="razao_social"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('razao_social') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- CNPJ -->
                        <div>
                            <label for="cnpj" class="block text-sm font-medium text-gray-700">CNPJ</label>
                            <input type="text" wire:model="cnpj" id="cnpj"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('cnpj') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Bandeira -->
                        <div>
                            <label for="bandeira_id" class="block text-sm font-medium text-gray-700">Bandeira</label>
                            <select wire:model="bandeira_id" id="bandeira_id"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Selecione uma bandeira</option>
                                @foreach($bandeiras as $bandeira)
                                    <option value="{{ $bandeira->id }}">
                                        {{ $bandeira->nome }} - {{ $bandeira->grupoEconomico->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bandeira_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModal"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ $unidadeId ? 'Atualizar' : 'Criar' }}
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
