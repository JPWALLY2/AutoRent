@extends('layouts.app')

@section('title', 'Dashboard | AutoRent')

@section('header', 'Dashboard')

@section('content')

    {{-- Título --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Visão geral
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Acompanhe as informações da sua locadora.
            </p>
        </div>

        <div class="text-sm text-slate-500">
            {{ now()->translatedFormat('d \d\e F \d\e Y') }}
        </div>

    </div>

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <x-stat-card title="Total de veículos" :value="$totalCars" description="Veículos cadastrados no sistema"
            icon="fa-solid fa-car-side" color="blue" />

        <x-stat-card title="Disponíveis" :value="$availableCars" description="Veículos disponíveis para aluguel"
            icon="fa-solid fa-circle-check" color="green" />

        <x-stat-card title="Alugados" :value="$rentedCars" description="Veículos atualmente alugados"
            icon="fa-solid fa-file-contract" color="orange" />

        <x-stat-card title="Em manutenção" :value="$maintenanceCars" description="Veículos indisponíveis para locação"
            icon="fa-solid fa-screwdriver-wrench" color="red" />

    </div>

    {{-- Indicadores secundários --}}
    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

        <x-stat-card title="Clientes cadastrados" :value="$totalCustomers" description="Total de clientes registrados"
            icon="fa-solid fa-user" color="blue" />

        <x-stat-card title="Aluguéis ativos" :value="$activeRentals" description="Locações em andamento"
            icon="fa-solid fa-file-circle-check" color="orange" />

    </div>

    {{-- Últimos aluguéis --}}
    <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-slate-200 p-5">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Últimos aluguéis
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Os cinco registros mais recentes
                </p>
            </div>

            <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                Ver todos
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">

                    <tr>
                        <th class="px-5 py-4">Cliente</th>
                        <th class="px-5 py-4">Veículo</th>
                        <th class="px-5 py-4">Retirada</th>
                        <th class="px-5 py-4">Devolução</th>
                        <th class="px-5 py-4">Valor</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($latestRentals as $rental)
                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">
                                {{ $rental->customer->name }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $rental->car->brand }}
                                {{ $rental->car->model }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $rental->start_date->format('d/m/Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $rental->end_date->format('d/m/Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">
                                R$ {{ number_format((float) $rental->total_amount, 2, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <x-status-badge :status="$rental->status" />
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Nenhum aluguel cadastrado.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Últimos veículos --}}
    <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-5">

            <h2 class="font-semibold text-slate-800">
                Veículos cadastrados recentemente
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Últimos veículos adicionados à frota
            </p>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse ($latestCars as $car)
                <div class="flex flex-col justify-between gap-3 p-5 sm:flex-row sm:items-center">

                    <div>
                        <p class="font-semibold text-slate-800">
                            {{ $car->brand }} {{ $car->model }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            {{ $car->year }} · {{ $car->plate }} · {{ $car->color }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-4">

                        <span class="font-semibold text-slate-700">
                            R$ {{ number_format((float) $car->daily_rate, 2, ',', '.') }}/dia
                        </span>

                        <x-status-badge :status="$car->status" />

                    </div>

                </div>

            @empty

                <div class="p-8 text-center text-sm text-slate-500">
                    Nenhum veículo cadastrado.
                </div>
            @endforelse

        </div>

    </div>

@endsection
