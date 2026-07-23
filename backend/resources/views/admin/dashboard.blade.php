@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Mesas registradas</div>
                <div class="text-2xl font-bold mt-2">{{ \App\Models\Mesa::count() }}</div>
            </div>

            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Pedidos abiertos</div>
                <div class="text-2xl font-bold mt-2">{{ \App\Models\Pedido::where('estado', 'abierto')->count() }}</div>
            </div>

            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Rondas pendientes</div>
                <div class="text-2xl font-bold mt-2">
                    {{ \App\Models\PedidoRonda::whereHas('items', fn($q) => $q->where('estado', 'pendiente'))->count() }}</div>
            </div>

            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Cierres recientes</div>
                <div class="text-2xl font-bold mt-2">{{ \App\Models\Cuenta::count() }}</div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="bg-white rounded shadow p-6 lg:col-span-2">
                <h2 class="text-lg font-semibold mb-3">Atajos rápidos</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('admin.mesas') }}" class="block p-3 bg-gray-50 rounded hover:bg-gray-100">Mapa de
                        mesas</a>
                    <a href="{{ route('admin.cocina') }}" class="block p-3 bg-gray-50 rounded hover:bg-gray-100">Pantalla de
                        cocina</a>
                    <a href="{{ route('admin.caja') }}" class="block p-3 bg-gray-50 rounded hover:bg-gray-100">Caja /
                        cierres</a>
                    <a href="{{ url('/api/docs') }}" class="block p-3 bg-gray-50 rounded hover:bg-gray-100">API (demo)</a>
                </div>
            </div>

            <div class="bg-white rounded shadow p-6">
                <h3 class="text-lg font-semibold mb-3">Últimos pedidos</h3>
                @php $ultimos = \App\Models\Pedido::with('mesa')->latest()->take(5)->get(); @endphp
                @if ($ultimos->isEmpty())
                    <p class="text-gray-600">No hay pedidos recientes.</p>
                @else
                    <ul class="space-y-2 text-sm">
                        @foreach ($ultimos as $p)
                            <li class="flex justify-between"><span>Pedido #{{ $p->id }} - Mesa
                                    {{ $p->mesa->numero ?? 'N/A' }}</span><span
                                    class="text-gray-500">{{ $p->created_at->diffForHumans() }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
