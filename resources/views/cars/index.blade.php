@extends('layouts.app')

@section('header', 'Veículos')

@section('content')

    <div class="space-y-6">

        {{-- Cabeçalho --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Veículos
                </h2>
                <p class="text-gray-500 mt-1">
                    Gerencie os veículos cadastrados no AutoRent.
                </p>
            </div>

            <a href="{{ route('cars.create') }}"
                class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-blue-400 text-white hover:bg-blue-700"
                title="Cadastrar Veículo">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>

        {{-- Mensagens --}}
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

        {{-- Pesquisa e filtros --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">

            <form action="{{ route('cars.index') }}" method="GET" class="grid grid-cols-12 gap-4 items-end">

                <div class="col-span-12 md:col-span-7">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pesquisar veículo
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Marca, modelo ou placa..."
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>

                <div class="col-span-12 md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Situação
                    </label>
                    <select name="status"
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                        <option value="">Todos</option>
                        <option value="available" @selected(request('status') === 'available')>
                            Disponível
                        </option>
                        <option value="rented" @selected(request('status') === 'rented')>
                            Alugado
                        </option>
                        <option value="maintenance" @selected(request('status') === 'maintenance')>
                            Em manutenção
                        </option>
                    </select>
                </div>

                <div class="col-span-12 md:col-span-2 flex gap-3">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-gray-400 text-white hover:bg-gray-700 cursor-pointer"
                        title="Pesquisar">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                    <a href="{{ route('cars.index') }}" id="clearFields"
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
                <h3 class="font-semibold text-gray-800">
                    Veículos cadastrados
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $cars->total() }} veículo(s) encontrado(s).
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-blue-50 text-xs uppercase text-slate-800">
                        <tr>
                            <th class="px-5 py-4">Veículo</th>
                            <th class="px-5 py-4">Placa</th>
                            <th class="px-5 py-4">Ano</th>
                            <th class="px-5 py-4">Diária</th>
                            <th class="px-5 py-4">Situação</th>
                            <th class="px-5 py-4 text-right">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($cars as $car)
                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">

                                        @if ($car->photo)
                                            <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->brand }}"
                                                class="w-14 h-11 object-cover rounded-lg">
                                        @else
                                            <div
                                                class="w-14 h-11 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                                <span>Carro</span>
                                            </div>
                                        @endif

                                        <div>
                                            <p class="font-semibold text-gray-800">
                                                {{ $car->brand }} {{ $car->model }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $car->color ?? 'Cor não informada' }}
                                            </p>
                                        </div>

                                    </div>
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-700">
                                    {{ $car->plate }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $car->year }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    R$ {{ number_format($car->daily_rate, 2, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <x-status-badge :status="$car->status" />
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end items-center gap-3">

                                        <a href="{{ route('cars.edit', $car) }}"
                                            class="text-blue-400 hover:text-blue-700 font-medium" title="Editar">
                                            <i class="fa-solid fa-pen text-base"></i>
                                        </a>

                                        <form action="{{ route('cars.destroy', $car) }}" method="POST"
                                            onsubmit="return confirm('Tem certeza que deseja excluir este veículo?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-red-400 hover:text-red-700 font-medium cursor-pointer"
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
                                    Nenhum veículo encontrado.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Paginação --}}
            @if ($cars->hasPages())
                <div class="p-5 border-t border-gray-100">
                    {{ $cars->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
