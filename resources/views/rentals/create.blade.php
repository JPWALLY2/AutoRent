@extends('layouts.app')

@section('header', 'Novo aluguel')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        <div>
            <h2 class="text-xl font-semibold text-gray-800">Cadastrar aluguel</h2>
            <p class="text-sm text-gray-500">Informe o cliente, veículo e período.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($customers->isEmpty())
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg">
                Cadastre pelo menos um cliente antes de criar um aluguel.
            </div>
        @endif

        @if ($cars->isEmpty())
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg">
                Não existem veículos disponíveis para aluguel.
            </div>
        @endif

        <form action="{{ route('rentals.store') }}" method="POST" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Cliente *</label>
                <select name="customer_id" required
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                    <option value="">Selecione um cliente</option>

                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                            {{ $customer->name }} - {{ $customer->cpf }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Veículo *</label>
                <select name="car_id" id="car_id" required
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                    <option value="">Selecione um veículo</option>

                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}" data-rate="{{ $car->daily_rate }}" @selected(old('car_id') == $car->id)>
                            {{ $car->brand }} {{ $car->model }}
                            - {{ $car->plate }}
                            - R$ {{ number_format($car->daily_rate, 2, ',', '.') }}/dia
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Data de retirada *</label>
                    <input type="date" name="start_date" id="start_date" min="{{ date('Y-m-d') }}"
                        value="{{ old('start_date') }}" required
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Data de devolução *</label>
                    <input type="date" name="end_date" id="end_date" min="{{ date('Y-m-d') }}"
                        value="{{ old('end_date') }}" required
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>
            </div>

            <div class="bg-blue-50 rounded-lg border-gray-300 p-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Diária</span>
                    <strong id="daily_rate">R$ 0,00</strong>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Quantidade de diárias</span>
                    <strong id="days">0</strong>
                </div>

                <div class="border-t border-blue-200 pt-2 flex justify-between">
                    <span class="font-semibold">Valor total estimado</span>
                    <strong id="total" class="text-blue-700 text-lg">R$ 0,00</strong>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Observações</label>
                <textarea name="notes" rows="3"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('rentals.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-white bg-red-400 hover:bg-red-700">
                    <i class="fa-solid fa-x"></i> Cancelar
                </a>

                <button type="submit" @disabled($customers->isEmpty() || $cars->isEmpty())
                    class="px-5 py-2.5 rounded-lg bg-blue-400 text-white hover:bg-blue-700 cursor-pointer">
                    <i class="fa-solid fa-plus"></i> Cadastrar aluguel
                </button>
            </div>
        </form>

    </div>

    <script>
        $(document).ready(function() {
            const $carSelect = $('#car_id');
            const $startDate = $('#start_date');
            const $endDate = $('#end_date');

            const $dailyRate = $('#daily_rate');
            const $days = $('#days');
            const $total = $('#total');

            function formatMoney(value) {
                return Number(value).toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            }

            function calculate() {
                const rate = Number(
                    $carSelect.find(':selected').data('rate') || 0
                );

                let days = 0;

                if ($startDate.val() && $endDate.val()) {
                    const start = new Date($startDate.val() + 'T00:00:00');
                    const end = new Date($endDate.val() + 'T00:00:00');

                    const difference = end - start;

                    if (difference >= 0) {
                        days = Math.max(1, Math.round(difference / 86400000));
                    }
                }

                $dailyRate.text(formatMoney(rate));
                $days.text(days);
                $total.text(formatMoney(rate * days));
            }

            function updateEndDateMin() {
                $endDate.attr('min', $startDate.val() || '{{ date('Y-m-d') }}');

                if (
                    $endDate.val() &&
                    $startDate.val() &&
                    $endDate.val() < $startDate.val()
                ) {
                    $endDate.val($startDate.val());
                }

                calculate();
            }

            $carSelect.on('change', calculate);
            $startDate.on('change', updateEndDateMin);
            $endDate.on('change', calculate);

            calculate();
        });
    </script>
@endsection
