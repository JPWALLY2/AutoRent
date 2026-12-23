@extends('layouts.guest')

@section('content')
    <div class="flex min-h-screen items-center justify-center px-4">

        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

            <h1 class="mb-2 text-center text-3xl font-bold text-blue-700">
                AutoRent
            </h1>

            <p class="mb-8 text-center text-sm text-gray-500">
                Sistema de gerenciamento de veículos
            </p>

            <h2 class="mb-6 text-xl font-semibold">
                Acessar sua conta
            </h2>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="mb-2 block text-sm">E-mail</label>

                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
                </div>


                <div class="mb-6">
                    <label class="mb-2 block text-sm">Senha</label>

                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2 pr-10">

                        <button type="button" id="togglePassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-blue-600 hover:text-blue-800 cursor-pointer">

                            <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                        </button>
                    </div>
                </div>


                <button class="w-full rounded-lg bg-blue-600 p-3 font-semibold text-white hover:bg-blue-700">
                    Entrar
                </button>
            </form>

        </div>

    </div>
@endsection
