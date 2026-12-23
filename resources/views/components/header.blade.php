<header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">

    <div class="flex items-center gap-3">

        <button id="openSidebar" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden"
            aria-label="Abrir menu">
            ☰
        </button>

        <div>
            <h2 class="text-lg font-bold text-slate-800">
                @yield('header', 'Dashboard')
            </h2>

            <p class="hidden text-xs text-slate-500 sm:block">
                Bem-vindo ao painel administrativo
            </p>
        </div>

    </div>

    <div class="flex items-center gap-3">

        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-slate-700">
                {{ auth()->user()->name }}
            </p>

            <p class="text-xs text-slate-500">
                {{ auth()->user()->role === 'admin' ? 'Administrador' : 'Funcionário' }}
            </p>
        </div>

        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-700">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" title="Sair"
                class="rounded-lg px-3 py-2 text-sm transition text-red-700 bg-red-100 cursor-pointer">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </button>
        </form>

    </div>

</header>
