<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function index()
    {
        // Indicadores dos veículos
        $totalCars = Car::count();

        $availableCars = Car::where('status', 'available')->count();

        $rentedCars = Car::where('status', 'rented')->count();

        $maintenanceCars = Car::where('status', 'maintenance')->count();

        // Indicadores dos clientes
        $totalCustomers = Customer::count();

        // Indicadores dos aluguéis
        $activeRentals = Rental::where('status', 'active')->count();


        // Últimos aluguéis registrados
        $latestRentals = Rental::with([
            'car',
            'customer',
            'user',
        ])
            ->latest()
            ->take(5)
            ->get();

        // Últimos veículos cadastrados
        $latestCars = Car::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCars',
            'availableCars',
            'rentedCars',
            'maintenanceCars',
            'totalCustomers',
            'activeRentals',
            'latestRentals',
            'latestCars'
        ));
    }
}
