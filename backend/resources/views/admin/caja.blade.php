@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Caja / Cierre</h1>
                <p class="text-gray-600">Aquí se revisan pedidos abiertos y cierres recientes del día.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-800 text-white rounded">Volver</a>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="bg-white rounded shadow p-4">
                <h2 class="text-lg font-semibold mb-3">Pedidos abiertos</h2>
                @if ($pedidosAbiertos->isEmpty())
                    <p class="text-gray-600">No hay pedidos activos.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($pedidosAbiertos as $pedido)
                            <div class="border rounded p-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold">Mesa {{ $pedido->mesa->numero ?? 'N/D' }}</span>
                                    <span class="text-sm text-gray-500">{{ $pedido->mesero->name ?? 'Mesero' }}</span>
                                </div>
                                <div class="text-sm text-gray-600 mt-2">
                                    @foreach ($pedido->rondas as $ronda)
                                        @foreach ($ronda->items as $item)
                                            <div>{{ $item->producto->nombre }} x{{ $item->cantidad }}</div>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded shadow p-4">
                <h2 class="text-lg font-semibold mb-3">Cierres recientes</h2>
                @if ($cuentas->isEmpty())
                    <p class="text-gray-600">Aún no hay cierres registrados.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($cuentas as $cuenta)
                            <div class="border rounded p-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold">Pedido #{{ $cuenta->pedido_id }}</span>
                                    <span class="text-sm text-gray-500">{{ $cuenta->created_at->format('d/m H:i') }}</span>
                                </div>
                                <div class="text-sm text-gray-600">Subtotal:
                                    ${{ number_format($cuenta->subtotal, 0, ',', '.') }}</div>
                                <div class="text-sm text-gray-600">Cajero: {{ $cuenta->cajero->name ?? 'N/D' }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
