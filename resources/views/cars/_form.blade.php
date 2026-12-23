@php
    $isEditing = isset($car);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Marca *
        </label>
        <input type="text" name="brand" value="{{ old('brand', $car->brand ?? '') }}" placeholder="Ex: Toyota"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
            required>
        @error('brand')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Modelo *
        </label>
        <input type="text" name="model" value="{{ old('model', $car->model ?? '') }}" placeholder="Ex: Corolla"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
            required>
        @error('model')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Ano *
        </label>
        <input type="number" name="year" value="{{ old('year', $car->year ?? '') }}"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
            required>
        @error('year')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Placa *
        </label>
        <input type="text" name="plate" value="{{ old('plate', $car->plate ?? '') }}" placeholder="ABC1D23"
            maxlength="10"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2 uppercase"
            required>
        @error('plate')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Cor
        </label>
        <input type="text" name="color" value="{{ old('color', $car->color ?? '') }}" placeholder="Ex: Preto"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">
        @error('color')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Quilometragem *
        </label>
        <input type="number" name="mileage" value="{{ old('mileage', $car->mileage ?? 0) }}" min="0"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
            required>
        @error('mileage')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Valor da diária (R$) *
        </label>
        <input type="number" name="daily_rate" value="{{ old('daily_rate', $car->daily_rate ?? '') }}" step="0.01"
            min="0.01"
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
            required>
        @error('daily_rate')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Situação *
        </label>

        @if ($isEditing && $car->status === 'rented')
            <input type="hidden" name="status" value="available">
            <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-orange-700">
                Este veículo está alugado. A situação será mantida automaticamente.
            </div>
        @else
            <select name="status"
                class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2"
                required>
                <option value="available" @selected(old('status', $car->status ?? 'available') === 'available')>
                    Disponível
                </option>
                <option value="maintenance" @selected(old('status', $car->status ?? '') === 'maintenance')>
                    Em manutenção
                </option>
            </select>
        @endif

        @error('status')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Foto do veículo
        </label>

        @if ($isEditing && $car->photo)
            <img src="{{ asset('storage/' . $car->photo) }}" alt="Foto do veículo"
                class="w-40 h-28 object-cover rounded-lg mb-3">
        @endif

        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
            class="w-full rounded-lg border border-gray-300 p-2">

        <p class="text-xs text-gray-500 mt-1">
            Formatos JPG, PNG ou WEBP. Tamanho máximo: 2 MB.
        </p>

        @error('photo')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Descrição
        </label>

        <textarea name="description" rows="4" placeholder="Informações adicionais sobre o veículo..."
            class="w-full border rounded-lg border-gray-300 focus:border-blue-500 focus:outline focus:outline-blue-500 px-3 py-2">{{ old('description', $car->description ?? '') }}</textarea>

        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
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
