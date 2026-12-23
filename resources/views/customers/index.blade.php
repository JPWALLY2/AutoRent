@extends('layouts.app')

@section('header', 'Clientes')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Clientes</h2>
                <p class="text-gray-500 mt-1">
                    Gerencie os clientes cadastrados no AutoRent.
                </p>
            </div>

            <a href="{{ route('customers.create') }}"
                class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-blue-400 text-white hover:bg-blue-700"
                title="Cadastrar Clientes">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <form action="{{ route('customers.index') }}" method="GET" class="grid grid-cols-12 gap-4 items-end">

                <div class="col-span-12 md:col-span-10">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pesquisar cliente
                    </label>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Pesquisar por nome, CPF ou telefone..."
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>

                <div class="col-span-12 md:col-span-2">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-gray-400 text-white hover:bg-gray-700 cursor-pointer"
                        title="Pesquisar">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                    <a href="{{ route('customers.index') }}" id="clearFields"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 {{ request()->query() ? '' : 'hidden' }}"
                        title="Limpar">
                        <i class="fa-solid fa-eraser"></i>
                    </a>
                </div>

            </form>
        </div>

        {{-- Tabela --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Clientes cadastrados</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $customers->total() }} cliente(s) encontrado(s).
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-blue-50 text-xs uppercase text-slate-800">
                        <tr>
                            <th class="px-5 py-4">Nome</th>
                            <th class="px-5 py-4">CPF</th>
                            <th class="px-5 py-4">Telefone</th>
                            <th class="px-5 py-4">Cidade</th>
                            <th class="px-5 py-4">Aluguéis</th>
                            <th class="px-5 py-4 text-right">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $customer->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $customer->email ?? 'Sem e-mail' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $customer->cpf }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $customer->phone }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $customer->city }}/{{ $customer->state }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $customer->rentals_count }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end items-center gap-3">

                                        <a href="{{ route('customers.show', $customer) }}"
                                            class="text-gray-400 hover:text-gray-700">
                                            <i class="fa-solid fa-eye text-base"></i>
                                        </a>

                                        <a href="{{ route('customers.edit', $customer) }}"
                                            class="text-blue-400 hover:text-blue-700" title="Editar">
                                            <i class="fa-solid fa-pen text-base"></i>
                                        </a>

                                        <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                                            onsubmit="return confirm('Tem certeza que deseja excluir este cliente?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-400 hover:text-red-700 cursor-pointer"
                                                title="Excluir">
                                                <i class="fa-solid fa-trash-can text-base"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                    Nenhum cliente encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if ($customers->hasPages())
                <div class="p-5 border-t border-gray-100">
                    {{ $customers->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
