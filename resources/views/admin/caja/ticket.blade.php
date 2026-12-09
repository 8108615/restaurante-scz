<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-receipt text-emerald-400"></i>
                <span>Comprobante de Venta {{ $venta->numero_ticket }}</span>
            </h2>

            <div class="flex items-center gap-3">
                <button onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-sm rounded-lg shadow transition">
                    <i class="fas fa-print"></i> Imprimir Ticket
                </button>
                <a href="{{ route('admin.caja.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                    <i class="fas fa-arrow-left"></i> Volver a Caja
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-sm mx-auto bg-white text-gray-900 p-6 rounded-xl shadow-2xl font-mono text-xs space-y-4" id="area-ticket">
            <div class="text-center border-b border-dashed border-gray-400 pb-3">
                <img src="{{ asset('images/logo-scz.png') }}"
                     alt="Logo Restaurante SCZ"
                     class="w-16 h-16 mx-auto mb-1.5 rounded-full object-cover grayscale contrast-125">
                <h3 class="text-base font-extrabold uppercase">RESTAURANTE SCZ</h3>
                <p>Santa Cruz de la Sierra - Bolivia</p>
                <p class="mt-1 font-bold">COMPROBANTE DE CONSUMO</p>
                <p>Ticket: <strong>{{ $venta->numero_ticket }}</strong></p>
                <p>Fecha: {{ $venta->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="border-b border-dashed border-gray-400 pb-3 space-y-1">
                <p><strong>Cliente:</strong> {{ $venta->cliente_razon_social }}</p>
                <p><strong>NIT / CI:</strong> {{ $venta->cliente_nit_ci }}</p>
                <p><strong>Ubicación:</strong> {{ $venta->pedido->mesa ? $venta->pedido->mesa->numero : 'Para Llevar' }}</p>
                <p><strong>Cajero:</strong> {{ $venta->cajero->name ?? 'N/A' }}</p>
            </div>

            <table class="w-full text-left border-b border-dashed border-gray-400 pb-3">
                <thead>
                    <tr class="border-b border-gray-300">
                        <th class="py-1">Cant</th>
                        <th class="py-1">Descripción</th>
                        <th class="py-1 text-right">Subt.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($venta->pedido->detalles as $det)
                    <tr>
                        <td class="py-1 align-top">{{ $det->cantidad }}</td>
                        <td class="py-1">{{ $det->producto->nombre }}</td>
                        <td class="py-1 text-right align-top">{{ number_format($det->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="space-y-1 text-right">
                <p class="text-sm font-extrabold">TOTAL: Bs. {{ number_format($venta->total, 2) }}</p>
                <p>Método de Pago: <span class="uppercase font-bold">{{ $venta->metodo_pago }}</span></p>
                <p>Recibido: Bs. {{ number_format($venta->monto_recibido, 2) }}</p>
                <p>Cambio: Bs. {{ number_format($venta->cambio, 2) }}</p>
            </div>

            <div class="text-center pt-3 border-t border-dashed border-gray-400 text-[11px]">
                <p class="font-bold">¡Gracias por su preferencia!</p>
                <p>Vuelva pronto</p>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            #area-ticket, #area-ticket * { visibility: visible; }
            #area-ticket { position: absolute; left: 0; top: 0; width: 80mm; box-shadow: none; }
        }
    </style>
</x-app-layout>
