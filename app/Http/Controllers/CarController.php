<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();

        // Pesquisa por marca, modelo ou placa
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('plate', 'like', "%{$search}%");
            });
        }

        // Filtro por situação
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cars = $query->latest()->paginate(10)->withQueryString();

        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'plate' => ['required', 'string', 'max:10', 'unique:cars,plate'],
            'color' => ['nullable', 'string', 'max:50'],
            'mileage' => ['required', 'integer', 'min:0'],
            'daily_rate' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['available', 'maintenance'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('cars', 'public');
        }

        Car::create($validated);

        return redirect()
            ->route('cars.index')
            ->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'plate' => [
                'required',
                'string',
                'max:10',
                Rule::unique('cars', 'plate')->ignore($car->id),
            ],
            'color' => ['nullable', 'string', 'max:50'],
            'mileage' => ['required', 'integer', 'min:0'],
            'daily_rate' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['available', 'maintenance'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Não permitir alterar a situação de um carro alugado
        $hasActiveRental = $car->rentals()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveRental) {
            $validated['status'] = 'rented';
        }

        if ($request->hasFile('photo')) {
            // Excluir a foto antiga
            if ($car->photo) {
                Storage::disk('public')->delete($car->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('cars', 'public');
        }

        $car->update($validated);

        return redirect()
            ->route('cars.index')
            ->with('success', 'Veículo atualizado com sucesso!');
    }

    public function destroy(Car $car)
    {
        if ($car->status === 'rented') {
            return redirect()
                ->route('cars.index')
                ->with('error', 'Não é possível excluir um veículo que está alugado.');
        }

        $car->delete();

        return redirect()
            ->route('cars.index')
            ->with('success', 'Veículo excluído com sucesso!');
    }
}
