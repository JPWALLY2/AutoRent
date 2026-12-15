<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('cpf', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->withCount('rentals')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'cpf' => ['required', 'string', 'max:14', 'unique:customers,cpf'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'driver_license' => ['nullable', 'string', 'max:30'],
            'zip_code' => ['nullable', 'string', 'max:10'],
            'address' => ['required', 'string', 'max:150'],
            'number' => ['required', 'string', 'max:20'],
            'complement' => ['nullable', 'string', 'max:100'],
            'neighborhood' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:2'],
        ]);

        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);

        // Verificar CPF duplicado sem considerar pontuação
        $cpfExists = Customer::where('cpf', $validated['cpf'])->exists();

        if ($cpfExists) {
            return back()
                ->withInput()
                ->withErrors(['cpf' => 'Este CPF já está cadastrado.']);
        }

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'rentals' => function ($query) {
                $query->with('car')->latest();
            }
        ]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'cpf' => [
                'required',
                'string',
                'max:14',
                Rule::unique('customers', 'cpf')->ignore($customer->id),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'driver_license' => ['nullable', 'string', 'max:30'],
            'zip_code' => ['nullable', 'string', 'max:10'],
            'address' => ['required', 'string', 'max:150'],
            'number' => ['required', 'string', 'max:20'],
            'complement' => ['nullable', 'string', 'max:100'],
            'neighborhood' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:2'],
        ]);

        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);

        $cpfExists = Customer::where('cpf', $validated['cpf'])
            ->where('id', '!=', $customer->id)
            ->exists();

        if ($cpfExists) {
            return back()
                ->withInput()
                ->withErrors(['cpf' => 'Este CPF já está cadastrado.']);
        }

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->rentals()->exists()) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Não é possível excluir um cliente que possui histórico de aluguéis.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }
}
