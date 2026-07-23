<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Panel Admin</title>
    @livewireStyles
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-6 border-b">
                <h2 class="text-lg font-bold">RestiPOS Demo</h2>
                <p class="text-sm text-gray-600 mt-1">Administrador</p>
            </div>
            <nav class="p-4">
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="block px-3 py-2 rounded hover:bg-gray-100">Dashboard</a></li>
                    <li><a href="{{ route('admin.mesas') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Mapa de
                            mesas</a></li>
                    <li><a href="{{ route('admin.cocina') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Pantalla
                            de cocina</a></li>
                    <li><a href="{{ route('admin.caja') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Caja /
                            Cierres</a></li>
                </ul>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="bg-white border-b p-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button class="md:hidden px-2 py-1 bg-gray-200 rounded">☰</button>
                    <h1 class="text-lg font-semibold">Panel - Caja / Admin</h1>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-sm text-gray-600">Usuario Demo</div>
                </div>
            </header>

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.1/echo.iife.js"></script>
    <script>
        window.addEventListener('notify', function(e) {
            const type = e.detail.type || 'info';
            const message = e.detail.message || '';
            // Simple notification: use alert for now
            if (type === 'error') {
                alert('Error: ' + message);
            } else if (type === 'warning') {
                alert('Atención: ' + message);
            } else {
                alert(message);
            }
        });
    </script>
</body>

</html>
