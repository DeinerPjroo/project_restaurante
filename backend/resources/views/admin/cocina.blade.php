@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Pantalla de Cocina</h1>
                <p class="text-gray-600">Aquí llegan las comandas de los meseros en tiempo real.</p>
            </div>
            <button class="px-4 py-2 bg-blue-600 text-white rounded" onclick="window.location.reload();">Actualizar</button>
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            @foreach ($rondas as $ronda)
                <div class="bg-white rounded shadow p-4 border border-gray-200">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Pedido #{{ $ronda->pedido->id }} · Mesa
                                {{ $ronda->pedido->mesa->numero }}</p>
                            <p class="text-lg font-semibold">Ronda {{ $ronda->numero_ronda }}</p>
                        </div>
                        <span
                            class="text-sm font-semibold px-2 py-1 rounded bg-yellow-100 text-yellow-800">{{ ucfirst($ronda->estado ?? 'pendiente') }}</span>
                    </div>

                    <div class="space-y-2">
                        @foreach ($ronda->items as $item)
                            <div class="rounded border p-3">
                                <div class="font-medium">{{ $item->producto->nombre ?? 'Producto' }}</div>
                                <div class="text-sm text-gray-600">x{{ $item->cantidad }} · {{ $item->estado }}</div>
                                <div class="text-sm text-gray-600">{{ $item->notas ?? 'Sin notas' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
