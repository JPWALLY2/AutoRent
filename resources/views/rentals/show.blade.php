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

                <p>{{ $rental->customer->name }}</p>
                <p class="text-sm text-gray-500">CPF: {{ $rental->customer->cpf }}</p>
                <p class="text-sm text-gray-500">Telefone: {{ $rental->customer->phone }}</p>

                <a href="{{ route('customers.show', $rental->customer) }}" class="text-blue-600 text-sm hover:underline">
                    Ver cliente
                </a>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm space-y-3">
                <h3 class="font-semibold text-gray-800">Veículo</h3>

                <p>{{ $rental->car->brand }} {{ $rental->car->model }}</p>
                <p class="text-sm text-gray-500">Placa: {{ $rental->car->plate }}</p>
                <p class="text-sm text-gray-500">Diária:
                    R$ {{ number_format($rental->daily_rate, 2, ',', '.') }}
                </p>
            </div>

        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm space-y-4">
            <h3 class="font-semibold text-gray-800">Informações do aluguel</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Retirada</p>
                    <p class="font-medium">{{ $rental->start_date->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Devolução prevista</p>
                    <p class="font-medium">{{ $rental->end_date->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Devolução realizada</p>
                    <p class="font-medium">
                        {{ $rental->returned_at?->format('d/m/Y H:i') ?? 'Não realizada' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Responsável</p>
                    <p class="font-medium">{{ $rental->user?->name ?? 'Não informado' }}</p>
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
                    <p>{{ $rental->notes }}</p>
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
                            class="w-full border rounded-lg px-3 py-2" placeholder="Ex.: 45000">
                    </div>

                    <button type="submit" onclick="return confirm('Confirmar a devolução deste veículo?')"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Registrar devolução
                    </button>
                </form>

                <div class="border-t pt-4">
                    <form action="{{ route('rentals.cancel', $rental) }}" method="POST">
                        @csrf

                        <button type="submit" onclick="return confirm('Tem certeza que deseja cancelar este aluguel?')"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                            Cancelar aluguel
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
