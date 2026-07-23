<div>
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold">Resumen de Mesas</h2>
            <p class="text-sm text-gray-600">Total: {{ count($mesas) }} | Libres:
                {{ collect($mesas)->where('estado', 'libre')->count() }} | Ocupadas:
                {{ collect($mesas)->where('estado', 'ocupada')->count() }}</p>
        </div>
        <button wire:click="loadMesas" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
    </div>

    @if (count($mesas) === 0)
        <div class="p-6 bg-white rounded shadow text-center text-gray-700">No hay mesas registradas aún.</div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4" wire:poll.5s="loadMesas">
            @foreach ($mesas as $mesa)
                <?php $estado = $mesa['estado']; ?>
                <div class="p-4 rounded shadow border border-gray-200"
                    style="background: {{ $estado == 'libre' ? '#d1fae5' : ($estado == 'ocupada' ? '#fef3c7' : ($estado == 'pedido_enviado' ? '#fee2e2' : '#e0f2fe')) }}">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="text-lg font-semibold">Mesa {{ $mesa['numero'] }}</h3>
                            <p class="text-sm text-gray-700">Zona: {{ $mesa['zona'] ?? '-' }}</p>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-semibold rounded {{ $estado == 'libre' ? 'bg-green-100 text-green-800' : ($estado == 'ocupada' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">{{ ucfirst($estado) }}</span>
                    </div>

                    @if (count($mesa['pedidos'] ?? []) > 0)
                        @php $pedido = $mesa['pedidos'][0]; @endphp
                        <div class="mb-3 text-left">
                            <div class="text-sm font-semibold">Pedido #{{ $pedido['id'] }}</div>
                            <div class="text-xs text-gray-600">Mesero: {{ $pedido['mesero_id'] ?? 'N/D' }}</div>
                        </div>

                        @foreach ($pedido['rondas'] ?? [] as $ronda)
                            <div class="mb-3 p-3 bg-white rounded border border-gray-200">
                                <div class="text-sm font-semibold mb-2">Ronda
                                    {{ $ronda['numero_ronda'] ?? $ronda['id'] }}</div>
                                @if (count($ronda['items'] ?? []) === 0)
                                    <p class="text-sm text-gray-500">Sin ítems.</p>
                                @else
                                    <div class="space-y-2">
                                        @php $hasPendiente = false; @endphp
                                        @foreach ($ronda['items'] as $item)
                                            @if ($item['estado'] === 'pendiente')
                                                @php $hasPendiente = true; @endphp
                                            @endif
                                            <div class="flex items-center justify-between gap-2 text-sm">
                                                <div>
                                                    <div class="font-medium">
                                                        {{ $item['producto']['nombre'] ?? 'Ítem' }}</div>
                                                    <div class="text-xs text-gray-600">x{{ $item['cantidad'] }} ·
                                                        {{ $item['estado'] }}</div>
                                                </div>
                                                @if ($item['estado'] === 'pendiente')
                                                    <button wire:click="marcarEntregado({{ $item['id'] }})"
                                                        class="px-2 py-1 bg-indigo-600 text-white rounded text-xs">Entregado</button>
                                                @endif
                                            </div>
                                        @endforeach

                                        @if ($hasPendiente)
                                            <div class="mt-2">
                                                <button wire:click="enviarRonda({{ $ronda['id'] }})"
                                                    class="w-full px-3 py-2 bg-orange-600 text-white rounded">Enviar a
                                                    cocina</button>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        <button wire:click="cerrarCuenta({{ $pedido['id'] }})"
                            class="w-full px-4 py-2 bg-red-600 text-white rounded">Cerrar cuenta</button>
                    @else
                        <p class="text-sm text-gray-700 mb-4">Mesa libre, sin pedidos activos.</p>
                        <button wire:click="abrirMesa({{ $mesa['id'] }})"
                            class="w-full px-4 py-2 bg-green-600 text-white rounded">Abrir mesa</button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
