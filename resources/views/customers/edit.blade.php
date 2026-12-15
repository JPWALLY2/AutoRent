@extends('layouts.app')

@section('header', 'Editar cliente')

@section('content')
    <div class="max-w-5xl mx-auto">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Editar cliente</h2>
            <p class="text-gray-500 mt-1">
                Atualize os dados de {{ $customer->name }}.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                @include('customers._form')
            </form>
        </div>

    </div>
@endsection
