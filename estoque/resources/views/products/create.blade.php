<x-app-layout>
    {{-- Cabeçalho da Página --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Adicionar Novo Produto') }}
        </h2>
    </x-slot>

    {{-- Conteúdo Principal da Página --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Formulário de Criação --}}
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf  {{-- Token de segurança obrigatório --}}

                        {{-- Campo: Nome do Produto --}}
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nome do Produto</label>
                            <input type="text" name="name" id="name" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        {{-- Campo: Descrição --}}
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Descrição</label>
                            <textarea name="description" id="description" rows="3" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        </div>

                        {{-- Campo: Quantidade --}}
                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantidade em Estoque</label>
                            <input type="number" name="quantity" id="quantity" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        {{-- Campo: Preço Unitário --}}
                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700">Preço Unitário (Ex: 10.50)</label>
                            <input type="number" name="price" id="price" step="0.01" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        {{-- Botões de Ação --}}
                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900">
                                Salvar Produto
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>