@extends('layouts.app')

@section('header', 'Detalhes do aluguel')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-semibold">Aluguel #{{ $rental->id }}</h2>
                <p class="text-sm text-gray-500">Informações da locação</p>
            </div>

            <x-status-badge :status="$rental->status" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-white p-6 rounded-xl shadow-sm space-y-3">
                <h3 class="font-semibold text-gray-800">Cliente</h3>

                <div class="grid grid-cols-1 md:grid-cols-1 py-1 px-2 gap-2 text-sm">
                    <div>
                        <p class="text-gray-500 pb-1">
                        </p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $rental->customer->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 pb-1"> CPF </p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $rental->customer->cpf }}</p>

                    </div>
                    <div>
                        <p class="text-gray-500 pb-1"> Telefone </p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $rental->customer->phone }} </p>

                    </div>
                </div>

                <a href="{{ route('customers.show', $rental->customer) }}" class="text-blue-800 text-sm hover:underline">
                    Ver cliente
                </a>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm space-y-3">
                <h3 class="font-semibold text-gray-800">Veículo</h3>

                <div class="grid grid-cols-1 md:grid-cols-1 py-1 px-2 gap-2 text-sm">
                    <div>
                        <p class="text-grey-500 pb-1">
                        </p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $rental->car->brand }} {{ $rental->car->model }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 pb-1">Placa </p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ $rental->car->plate }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 pb-1">Diária R$</p>
                        <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                            {{ number_format($rental->daily_rate, 2, ',', '.') }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm space-y-4">
            <h3 class="font-semibold text-gray-800">Informações do aluguel</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Retirada</p>
                    <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                        {{ $rental->start_date->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Devolução prevista</p>
                    <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                        {{ $rental->end_date->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Devolução realizada</p>
                    <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                        {{ $rental->returned_at?->format('d/m/Y H:i') ?? 'Não realizada' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Responsável</p>
                    <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">
                        {{ $rental->user?->name ?? 'Não informado' }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-gray-500">Valor total</p>
                <p class="text-2xl font-bold text-blue-700">
                    R$ {{ number_format($rental->total_amount, 2, ',', '.') }}
                </p>
            </div>

            @if ($rental->notes)
                <div class="border-t pt-4">
                    <p class="text-sm text-gray-500">Observações</p>
                    <p class="font-medium text-gray-800 bg-blue-50 rounded-md py-1 px-2">{{ $rental->notes }}</p>
                </div>
            @endif
        </div>

        @if ($rental->status === 'active')
            <div class="bg-white p-6 rounded-xl shadow-sm space-y-4">
                <h3 class="font-semibold">Ações do aluguel</h3>

                <form action="{{ route('rentals.return', $rental) }}" method="POST" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Quilometragem na devolução
                        </label>

                        <input type="number" name="return_mileage" min="{{ $rental->car->mileage }}"
                            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                            placeholder="Ex.: 45000">
                    </div>

                    <button type="submit" onclick="return confirm('Confirmar a devolução deste veículo?')"
                        class="bg-green-400 hover:bg-green-700 text-white px-4 py-2 rounded-lg cursor-pointer left-0">
                        <i class="fa-solid fa-flag-checkered"></i> Registrar devolução
                    </button>
                </form>

                <div class="border-t pt-4">
                    <form action="{{ route('rentals.cancel', $rental) }}" method="POST">
                        @csrf

                        <button type="submit" onclick="return confirm('Tem certeza que deseja cancelar este aluguel?')"
                            class="px-5 py-2.5 rounded-lg border border-gray-300 text-white bg-red-400 hover:bg-red-700">
                            <i class="fa-solid fa-x"></i> Cancelar aluguel
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <a href="{{ route('rentals.index') }}" class="inline-block text-gray-600 hover:underline">
            Voltar para aluguéis
        </a>

    </div>
@endsection
