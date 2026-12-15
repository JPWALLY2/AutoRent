@extends('layouts.app')

@section('header', 'Cadastrar cliente')

@section('content')
    <div class="max-w-5xl mx-auto">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Novo cliente</h2>
            <p class="text-gray-500 mt-1">
                Preencha os dados pessoais e o endereço do cliente.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf

                @include('customers._form')
            </form>
        </div>

    </div>
@endsection
