@extends('layouts.app')

@section('header', 'Detalhes do cliente')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    {{ $customer->name }}
                </h2>
                <p class="text-gray-500 mt-1">Informações do cliente.</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('customers.index') }}"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-white bg-red-400 hover:bg-red-700" title="Voltar">
                    <i class="fa-solid fa-arrow-left text-base"></i>
                </a>

                <a href="{{ route('customers.edit', $customer) }}"
                    class="px-4 py-2 rounded-lg bg-blue-400 text-white hover:bg-blue-700" title="Editar">
                    <i class="fa-solid fa-pen text-base"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-5">Dados pessoais</h3>

                <div class="grid md:grid-cols-2 grid-cols-1 gap-5 text-sm">
                    <div>
                        <p class="text-gray-500 pb-1">Nome completo</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">{{ $customer->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">CPF</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">{{ $customer->cpf }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">Telefone</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">{{ $customer->phone }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">E-mail</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->email ?? 'Não informado' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">CNH</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->driver_license ?? 'Não informada' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-5">Endereço</h3>

                <div class="grid md:grid-cols-2 grid-cols-1 gap-5 text-sm">
                    <div>
                        <p class="text-gray-500 pb-1">Logradouro</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->address }}, {{ $customer->number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">Complemento</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->complement ?? 'Não informado' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">Bairro</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->neighborhood ?? 'Não informado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">Cidade / Estado</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->city }}/{{ $customer->state }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 pb-1">CEP</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $customer->zip_code ?? 'Não informado' }}</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Histórico de aluguéis</h3>
                <p class="text-sm text-gray-500">
                    {{ $customer->rentals->count() }} aluguel(is) registrado(s).
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-blue-50 text-xs uppercase text-slate-800">
                        <tr>
                            <th class="px-5 py-4">Veículo</th>
                            <th class="px-5 py-4">Retirada</th>
                            <th class="px-5 py-4">Devolução prevista</th>
                            <th class="px-5 py-4">Valor</th>
                            <th class="px-5 py-4">Situação</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($customer->rentals as $rental)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $rental->car->brand }} {{ $rental->car->model }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $rental->start_date->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $rental->end_date->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    R$ {{ number_format($rental->total_amount, 2, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <x-status-badge :status="$rental->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    Este cliente ainda não possui aluguéis registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
