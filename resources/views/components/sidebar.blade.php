<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-slate-900 text-white transition-transform duration-300 md:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-20 items-center justify-between border-b border-slate-700 px-6">

        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600">
                <span class="text-xl font-bold">A</span>
            </div>

            <div>
                <h1 class="text-xl font-bold tracking-wide">AutoRent</h1>
                <p class="text-xs text-slate-400">Gestão de veículos</p>
            </div>

        </a>

        <button id="closeSidebar" class="text-slate-400 hover:text-white md:hidden" aria-label="Fechar menu">
            ✕
        </button>

    </div>

    {{-- Navegação --}}
    <nav class="flex-1 space-y-2 overflow-y-auto p-4">

        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Principal
        </p>

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('dashboard')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
        
        <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Gerenciamento
        </p>

        <a href="{{ route('cars.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('cars.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <i class="fas fa-car"></i>
            <span>Veículos</span>
        </a>

        <a href="{{ route('customers.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('customers.*')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <i class="fas fa-users"></i>
            <span>Clientes</span>
        </a>

        <a href="{{ route('rentals.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('rentals.*')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <i class="fas fa-file-contract"></i>
            <span>Aluguéis</span>
        </a>

        <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Outros
        </p>

        <a href="#"
            class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-chart-column"></i>
            Relatórios
            <span class="ml-auto text-xs text-slate-500">Em breve</span>
        </a>

    </nav>

    {{-- Rodapé --}}
    <div class="border-t border-slate-700 p-4">

        <div class="flex items-center gap-3 rounded-lg bg-slate-800 p-3">

            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 font-semibold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-medium">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-slate-400">
                    {{ auth()->user()->role === 'admin' ? 'Administrador' : 'Funcionário' }}
                </p>
            </div>

        </div>

    </div>

</aside>
