@extends('layouts.app')

@section('header', 'Editar veículo')

@section('content')
    <div class="max-w-5xl mx-auto">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Editar veículo
            </h2>
            <p class="text-gray-500 mt-1">
                Atualize as informações de {{ $car->brand }} {{ $car->model }}.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('cars._form')
            </form>
        </div>

    </div>
@endsection
