@extends('layouts.app')

@section('header', 'Aluguéis')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Gerenciamento de aluguéis</h2>
                <p class="text-sm text-gray-500">Consulte e gerencie os aluguéis.</p>
            </div>

            <a href="{{ route('rentals.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Novo aluguel
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesquisa e filtros --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">

            <form method="GET" class="grid grid-cols-12 gap-4 items-end">

                <div class="col-span-12 md:col-span-7">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pesquisar aluguéis
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cliente, veículo ou placa"
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>

                <div class="col-span-12 md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Situação
                    </label>
                    <select name="status"
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                        <option value="">Todos</option>
                        <option value="active" @selected(request('status') === 'active')>Ativo</option>
                        <option value="completed" @selected(request('status') === 'completed')>Finalizado</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelado</option>
                    </select>
                </div>

                <div class="col-span-12 md:col-span-2 flex gap-3">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-gray-800 text-white hover:bg-gray-900">
                        Pesquisar
                    </button>

                    <a href="{{ route('rentals.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Limpar
                    </a>
                </div>

            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Veículo</th>
                        <th class="p-4">Período</th>
                        <th class="p-4">Valor</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($rentals as $rental)
                        <tr>
                            <td class="p-4 font-medium">
                                {{ $rental->customer->name }}
                            </td>

                            <td class="p-4">
                                {{ $rental->car->brand }} {{ $rental->car->model }}
                                <div class="text-xs text-gray-500">
                                    {{ $rental->car->plate }}
                                </div>
                            </td>

                            <td class="p-4">
                                {{ $rental->start_date->format('d/m/Y') }}
                                até
                                {{ $rental->end_date->format('d/m/Y') }}
                            </td>

                            <td class="p-4">
                                R$ {{ number_format($rental->total_amount, 2, ',', '.') }}
                            </td>

                            <td class="p-4">
                                <x-status-badge :status="$rental->status" />
                            </td>

                            <td class="p-4">
                                <a href="{{ route('rentals.show', $rental) }}" class="text-blue-600 hover:underline">
                                    Detalhes
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Nenhum aluguel encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $rentals->links() }}
        </div>

    </div>
@endsection
