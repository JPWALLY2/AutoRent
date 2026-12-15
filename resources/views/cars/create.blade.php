@extends('layouts.app')

@section('header', 'Cadastrar veículo')

@section('content')
    <div class="max-w-5xl mx-auto">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Novo veículo
            </h2>
            <p class="text-gray-500 mt-1">
                Preencha as informações para cadastrar um veículo.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('cars._form')
            </form>
        </div>

    </div>
@endsection
