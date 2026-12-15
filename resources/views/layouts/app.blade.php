<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AutoRent')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50">

    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/50 md:hidden">
    </div>

    <div class="min-h-screen">

        {{-- Sidebar --}}
        <x-sidebar />

        {{-- Conteúdo principal --}}
        <div class="min-h-screen md:ml-64">

            {{-- Header --}}
            <x-header />

            {{-- Página --}}
            <main class="p-4 sm:p-6 lg:p-8">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>
