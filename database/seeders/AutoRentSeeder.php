<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Seeder;

class AutoRentSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador responsável pelos registros
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        // Veículos
        $car1 = Car::updateOrCreate(
            ['plate' => 'ABC1D23'],
            [
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2024,
                'color' => 'Prata',
                'mileage' => 15000,
                'daily_rate' => 180.00,
                'description' => 'Sedan completo, automático.',
                'status' => 'rented',
            ]
        );

        $car2 = Car::updateOrCreate(
            ['plate' => 'DEF4G56'],
            [
                'brand' => 'Chevrolet',
                'model' => 'Onix',
                'year' => 2023,
                'color' => 'Branco',
                'mileage' => 22000,
                'daily_rate' => 130.00,
                'description' => 'Hatch econômico.',
                'status' => 'available',
            ]
        );

        // Clientes
        $customer1 = Customer::updateOrCreate(
            ['cpf' => '12345678900'],
            [
                'name' => 'João da Silva',
                'phone' => '(53) 99999-1111',
                'email' => 'joao@email.com',
                'driver_license' => '12345678900',
                'city' => 'Pelotas',
                'state' => 'RS',
            ]
        );

        Customer::updateOrCreate(
            ['cpf' => '98765432100'],
            [
                'name' => 'Maria Oliveira',
                'phone' => '(53) 99999-2222',
                'email' => 'maria@email.com',
                'driver_license' => '98765432100',
                'city' => 'Pelotas',
                'state' => 'RS',
            ]
        );

        // Aluguel ativo
        Rental::firstOrCreate(
            [
                'car_id' => $car1->id,
                'customer_id' => $customer1->id,
                'start_date' => now()->toDateString(),
            ],
            [
                'user_id' => $admin->id,
                'end_date' => now()->addDays(5)->toDateString(),
                'daily_rate' => 180.00,
                'total_amount' => 900.00,
                'status' => 'active',
                'notes' => 'Aluguel de teste.',
            ]
        );
    }
}
