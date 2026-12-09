<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-amber-400"></i>
                <span>Comprobante de Arqueo y Cierre de Caja #{{ $caja->id }}</span>
            </h2>

            <div class="flex items-center gap-3">
                <button onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-sm rounded-lg shadow transition">
                    <i class="fas fa-print"></i> Imprimir Arqueo
                </button>
                <a href="{{ route('admin.caja.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                    <i class="fas fa-arrow-left"></i> Volver a Caja
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        @php
            $totalEgresos = $caja->egresos->sum('monto');
            $efectivoEsperado = ($caja->monto_inicial + $porMetodo['efectivo']) - $totalEgresos;
        @endphp

        <div class="max-w-sm mx-auto bg-white text-gray-900 p-6 rounded-xl shadow-2xl font-mono text-xs space-y-4" id="area-arqueo">
            <div class="text-center border-b border-dashed border-gray-400 pb-3">
                <img src="{{ asset('images/logo-scz.png') }}"
                     alt="Logo Restaurante SCZ"
                     class="w-16 h-16 mx-auto mb-1.5 rounded-full object-cover grayscale contrast-125">
                <h3 class="text-base font-extrabold uppercase">RESTAURANTE SCZ</h3>
                <p>Santa Cruz de la Sierra - Bolivia</p>
                <p class="mt-1 font-bold">CIERRE Y ARQUEO DE CAJA</p>
                <p>Turno #{{ str_pad($caja->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>

            <div class="border-b border-dashed border-gray-400 pb-3 space-y-1">
                <p><strong>Cajero:</strong> {{ $caja->usuario->name ?? 'N/A' }}</p>
                <p><strong>Apertura:</strong> {{ $caja->fecha_apertura->format('d/m/Y H:i') }}</p>
                <p><strong>Cierre:</strong> {{ $caja->fecha_cierre ? $caja->fecha_cierre->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                <p><strong>Tickets emitidos:</strong> {{ $caja->ventas->count() }}</p>
            </div>

            <div class="border-b border-dashed border-gray-400 pb-3 space-y-1.5">
                <p class="font-bold uppercase underline">Desglose de Ingresos:</p>
                <div class="flex justify-between">
                    <span>Base Inicial:</span>
                    <span>Bs. {{ number_format($caja->monto_inicial, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ventas Efectivo:</span>
                    <span>Bs. {{ number_format($porMetodo['efectivo'], 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ventas QR Simple:</span>
                    <span>Bs. {{ number_format($porMetodo['qr'], 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ventas Tarjeta:</span>
                    <span>Bs. {{ number_format($porMetodo['tarjeta'], 2) }}</span>
                </div>
                @if($porMetodo['mixto'] > 0)
                <div class="flex justify-between">
                    <span>Ventas Mixto:</span>
                    <span>Bs. {{ number_format($porMetodo['mixto'], 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold pt-1 border-t border-gray-300">
                    <span>TOTAL VENTAS:</span>
                    <span>Bs. {{ number_format($caja->total_ventas, 2) }}</span>
                </div>
            </div>

            <div class="border-b border-dashed border-gray-400 pb-3 space-y-1">
                <p class="font-bold uppercase underline">Salidas / Gastos:</p>
                @forelse($caja->egresos as $eg)
                <div class="flex justify-between">
                    <span class="truncate pr-2">{{ $eg->concepto }}</span>
                    <span>-{{ number_format($eg->monto, 2) }}</span>
                </div>
                @empty
                <p class="text-gray-500">Sin egresos registrados</p>
                @endforelse
                <div class="flex justify-between font-bold pt-1">
                    <span>TOTAL EGRESOS:</span>
                    <span>- Bs. {{ number_format($totalEgresos, 2) }}</span>
                </div>
            </div>

            <div class="space-y-1 text-right">
                <p class="font-bold">EFECTIVO EN GAVETA: Bs. {{ number_format($efectivoEsperado, 2) }}</p>
                <p class="text-sm font-extrabold">SALDO NETO TURNO: Bs. {{ number_format($caja->monto_final, 2) }}</p>
            </div>

            @if($caja->observaciones)
            <div class="border-t border-dashed border-gray-400 pt-2">
                <p><strong>Obs:</strong> {{ $caja->observaciones }}</p>
            </div>
            @endif

            <div class="text-center pt-6 space-y-6">
                <div class="border-t border-gray-500 w-40 mx-auto pt-1">Firma Cajero</div>
                <div class="border-t border-gray-500 w-40 mx-auto pt-1">Firma Administrador</div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            #area-arqueo, #area-arqueo * { visibility: visible; }
            #area-arqueo { position: absolute; left: 0; top: 0; width: 80mm; box-shadow: none; }
        }
    </style>
</x-app-layout>
