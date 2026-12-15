<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = Rental::with(['car', 'customer', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('car', function ($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('plate', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        $cars = Car::where('status', 'available')
            ->orderBy('brand')
            ->get();

        return view('rentals.create', compact('customers', 'cars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated) {

            $car = Car::whereKey($validated['car_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($car->status !== 'available') {
                throw ValidationException::withMessages([
                    'car_id' => 'Este veículo não está disponível para aluguel.',
                ]);
            }

            $hasConflict = Rental::where('car_id', $car->id)
                ->where('status', 'active')
                ->whereDate('start_date', '<=', $validated['end_date'])
                ->whereDate('end_date', '>=', $validated['start_date'])
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'car_id' => 'Este veículo já possui um aluguel nesse período.',
                ]);
            }

            $start = Carbon::parse($validated['start_date']);
            $end = Carbon::parse($validated['end_date']);

            // Uma locação no mesmo dia corresponde a uma diária.
            $days = max(1, $start->diffInDays($end));

            $dailyRate = $car->daily_rate;
            $total = $days * $dailyRate;

            Rental::create([
                'car_id' => $car->id,
                'customer_id' => $validated['customer_id'],
                'user_id' => Auth::id(),
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'daily_rate' => $dailyRate,
                'total_amount' => $total,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);

            $car->update([
                'status' => 'rented',
            ]);
        });

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Aluguel cadastrado com sucesso!');
    }

    public function show(Rental $rental)
    {
        $rental->load(['car', 'customer', 'user']);

        return view('rentals.show', compact('rental'));
    }

    public function returnRental(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'return_mileage' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        DB::transaction(function () use ($rental, $validated) {

            $rental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status !== 'active') {
                throw ValidationException::withMessages([
                    'rental' => 'Este aluguel não está ativo.',
                ]);
            }

            $car = Car::whereKey($rental->car_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                isset($validated['return_mileage']) &&
                $validated['return_mileage'] < $car->mileage
            ) {
                throw ValidationException::withMessages([
                    'return_mileage' => 'A quilometragem não pode ser menor que a atual.',
                ]);
            }

            $rental->update([
                'status' => 'completed',
                'returned_at' => now(),
            ]);

            $car->update([
                'status' => 'available',
                'mileage' => $validated['return_mileage']
                    ?? $car->mileage,
            ]);
        });

        return redirect()
            ->route('rentals.show', $rental)
            ->with('success', 'Veículo devolvido com sucesso!');
    }

    public function cancel(Rental $rental)
    {
        DB::transaction(function () use ($rental) {

            $rental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status !== 'active') {
                throw ValidationException::withMessages([
                    'rental' => 'Somente aluguéis ativos podem ser cancelados.',
                ]);
            }

            $car = Car::whereKey($rental->car_id)
                ->lockForUpdate()
                ->firstOrFail();

            $rental->update([
                'status' => 'cancelled',
            ]);

            $hasOtherActiveRental = Rental::where('car_id', $car->id)
                ->where('status', 'active')
                ->exists();

            if (!$hasOtherActiveRental) {
                $car->update([
                    'status' => 'available',
                ]);
            }
        });

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Aluguel cancelado com sucesso!');
    }
}
