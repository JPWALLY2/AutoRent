@php
    $isEditing = isset($customer);
@endphp

<div class="space-y-8">

    {{-- Dados pessoais --}}
    <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Dados pessoais
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nome completo *
                </label>

                <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    CPF *
                </label>

                <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $customer->cpf ?? '') }}"
                    maxlength="14" placeholder="000.000.000-00"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('cpf')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Telefone *
                </label>

                <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone ?? '') }}"
                    placeholder="(00) 00000-0000"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    E-mail
                </label>

                <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">

                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    CNH
                </label>

                <input type="text" name="driver_license"
                    value="{{ old('driver_license', $customer->driver_license ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">

                @error('driver_license')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- Endereço --}}
    <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Endereço
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label for="zip_code">CEP</label>

                <div class="relative">
                    <input type="text" name="zip_code" id="zip_code"
                        value="{{ old('zip_code', $customer->zip_code ?? '') }}" placeholder="00000-000"
                        class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">

                    <span id="cep-loading" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                        <span
                            class="block w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></span>
                    </span>
                </div>

                <p id="cep-message" class="text-sm mt-1"></p>

                @error('zip_code')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Estado (UF)
                </label>

                <input type="text" name="state" id="state" maxlength="2"
                    value="{{ old('state', $customer->state ?? '') }}" placeholder="RS"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">

                @error('state')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rua / Avenida *
                </label>

                <input type="text" name="address" id="address"
                    value="{{ old('address', $customer->address ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('address')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Número *
                </label>

                <input type="text" name="number" value="{{ old('number', $customer->number ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('number')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Complemento
                </label>

                <input type="text" name="complement" value="{{ old('complement', $customer->complement ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">

                @error('complement')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Bairro *
                </label>

                <input type="text" name="neighborhood" id="neighborhood"
                    value="{{ old('neighborhood', $customer->neighborhood ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('neighborhood')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Cidade *
                </label>

                <input type="text" name="city" id="city" value="{{ old('city', $customer->city ?? '') }}"
                    class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                    required>

                @error('city')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>


<div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
    <a href="{{ route('cars.index') }}"
        class="px-5 py-2.5 rounded-lg border border-gray-300 text-white bg-red-400 hover:bg-red-700">
        <i class="fa-solid fa-x"></i> Cancelar
    </a>

    <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-400 text-white hover:bg-blue-700 cursor-pointer">
        @if ($isEditing)
            <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
        @else
            <i class="fa-solid fa-plus"></i> Cadastrar veículo
        @endif
    </button>
</div>
