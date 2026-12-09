<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-cash-register text-amber-400"></i>
                <span>Caja, Cobros y Arqueo (Bs.)</span>
            </h2>

            @if($cajaAbierta)
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    CAJA ABIERTA — Base: Bs. {{ number_format($cajaAbierta->monto_inicial, 2) }}
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-red-500/15 text-red-400 border border-red-500/30">
                    <span class="w-2 h-2 rounded-full bg-red-400"></span>
                    CAJA CERRADA
                </span>
            @endif
        </div>
    </x-slot>

    <div class="py-8" x-data="cajaCobro()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(!$cajaAbierta)
                <!-- Formulario de Apertura de Caja -->
                @can('caja.abrir_cerrar')
                <div class="max-w-xl mx-auto bg-gray-900 border border-amber-500/40 rounded-2xl p-8 shadow-2xl text-center space-y-6">
                    <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 text-2xl">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Apertura de Turno de Caja</h3>
                        <p class="text-sm text-gray-400 mt-1">Ingresa el monto base en efectivo (cambio inicial en Bs.) para habilitar los cobros.</p>
                    </div>

                    <form action="{{ route('admin.caja.abrir') }}" method="POST" class="space-y-5 text-left">
                        @csrf
                        <div>
                            <label for="monto_inicial" class="block text-sm font-medium text-gray-300 mb-1">Monto Inicial en Caja (Bs.) *</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-amber-400 font-bold">Bs.</span>
                                <input type="number" step="0.50" min="0" name="monto_inicial" id="monto_inicial" value="200.00" required
                                       class="w-full pl-12 rounded-xl bg-gray-950 border-gray-700 text-gray-100 text-lg font-bold focus:border-amber-500 focus:ring-amber-500">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold rounded-xl text-sm shadow-lg transition flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i> Abrir Caja Ahora
                        </button>
                    </form>
                </div>
                @else
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8 text-center text-gray-400">
                    La caja se encuentra cerrada. Solicita a un administrador o cajero autorizado abrir turno.
                </div>
                @endcan
            @else
                @php
                    $totalEgresosTurno = $cajaAbierta->egresos->sum('monto');
                    $saldoNetoCaja = ($cajaAbierta->monto_inicial + $cajaAbierta->total_ventas) - $totalEgresosTurno;
                    $efectivoGaveta = ($cajaAbierta->monto_inicial + $resumenMetodos['efectivo']) - $totalEgresosTurno;
                @endphp

                <!-- Barra de Acción Rápida de Egresos -->
                <div class="flex justify-end">
                    <button type="button" @click="modalEgreso = true"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-xs rounded-lg shadow transition">
                        <i class="fas fa-minus-circle"></i> Registrar Gasto / Egreso de Caja
                    </button>
                </div>

                <!-- Tarjetas Principales de Caja Activa -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <span class="text-[11px] uppercase text-gray-400 font-semibold">Base Inicial</span>
                        <div class="text-xl font-bold text-white mt-1">Bs. {{ number_format($cajaAbierta->monto_inicial, 2) }}</div>
                    </div>

                    <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <span class="text-[11px] uppercase text-gray-400 font-semibold">Ventas del Turno</span>
                        <div class="text-xl font-bold text-emerald-400 mt-1">Bs. {{ number_format($cajaAbierta->total_ventas, 2) }}</div>
                        <div class="text-[10px] text-gray-500 mt-1">
                            Efec: {{ number_format($resumenMetodos['efectivo'], 2) }} | QR: {{ number_format($resumenMetodos['qr'], 2) }} | Tarj: {{ number_format($resumenMetodos['tarjeta'], 2) }}
                        </div>
                    </div>

                    <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <span class="text-[11px] uppercase text-rose-400 font-semibold">Egresos / Gastos</span>
                        <div class="text-xl font-bold text-rose-400 mt-1">- Bs. {{ number_format($totalEgresosTurno, 2) }}</div>
                        <div class="text-[10px] text-gray-500 mt-1">{{ $cajaAbierta->egresos->count() }} salidas registradas</div>
                    </div>

                    <div class="bg-gray-900 border border-amber-500/40 rounded-xl p-4">
                        <span class="text-[11px] uppercase text-amber-400 font-semibold">Efectivo en Gaveta</span>
                        <div class="text-xl font-bold text-amber-400 mt-1">Bs. {{ number_format($efectivoGaveta, 2) }}</div>
                        <div class="text-[10px] text-gray-400 mt-1">Total Turno: Bs. {{ number_format($saldoNetoCaja, 2) }}</div>
                    </div>

                    <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 flex flex-col justify-center">
                        @can('caja.abrir_cerrar')
                        <button type="button" @click="modalCierre = true"
                                class="w-full py-2.5 px-3 bg-rose-600/20 hover:bg-rose-600 text-rose-400 hover:text-white border border-rose-500/40 font-bold rounded-xl text-xs transition flex items-center justify-center gap-2">
                            <i class="fas fa-lock"></i> Arqueo y Cierre
                        </button>
                        @endcan
                    </div>
                </div>

                <!-- Comandas Pendientes de Cobro -->
                <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="font-bold text-base text-white flex items-center gap-2">
                            <i class="fas fa-hand-holding-usd text-emerald-400"></i>
                            <span>Cuentas Abiertas / Pendientes de Cobro</span>
                        </h3>
                        <span class="text-xs text-gray-400">{{ $pedidosPorCobrar->count() }} pendientes</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-300">
                            <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                                <tr>
                                    <th class="px-6 py-3.5">Comanda</th>
                                    <th class="px-6 py-3.5">Mesa / Cliente</th>
                                    <th class="px-6 py-3.5">Platos</th>
                                    <th class="px-6 py-3.5 text-center">Estado</th>
                                    <th class="px-6 py-3.5 text-right">Total a Cobrar</th>
                                    <th class="px-6 py-3.5 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($pedidosPorCobrar as $ped)
                                <tr class="hover:bg-gray-800/40 transition">
                                    <td class="px-6 py-4 font-bold text-amber-400">
                                        {{ $ped->codigo }}
                                        <div class="text-[11px] font-normal text-gray-500">{{ $ped->created_at->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-white">
                                        {{ $ped->mesa ? $ped->mesa->numero : 'Para Llevar' }}
                                        @if($ped->cliente_nombre)
                                            <span class="block text-xs font-normal text-gray-400">{{ $ped->cliente_nombre }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-400">
                                        {{ $ped->detalles->sum('cantidad') }} ítems
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                            {{ str_replace('_', ' ', $ped->estado) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-lg text-emerald-400">
                                        Bs. {{ number_format($ped->total, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button"
                                                @click="abrirModalCobro({{ $ped->id }}, '{{ $ped->codigo }}', '{{ $ped->mesa ? $ped->mesa->numero : 'Para Llevar' }}', {{ $ped->total }})"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-lg shadow transition">
                                            <i class="fas fa-money-bill-wave"></i> Cobrar Cuenta
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        No hay cuentas pendientes de cobro en este momento.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Egresos del Turno Actual -->
                @if($cajaAbierta->egresos->count() > 0)
                <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                    <div class="px-6 py-3.5 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="font-bold text-xs uppercase tracking-wider text-rose-400">
                            <i class="fas fa-receipt mr-1.5"></i> Gastos / Egresos Registrados en este Turno
                        </h3>
                        <span class="text-xs font-bold text-rose-400">Total: - Bs. {{ number_format($totalEgresosTurno, 2) }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left text-gray-300">
                            <thead class="uppercase bg-gray-800/60 text-gray-400 border-b border-gray-800">
                                <tr>
                                    <th class="px-6 py-2.5">Hora</th>
                                    <th class="px-6 py-2.5">Concepto</th>
                                    <th class="px-6 py-2.5">Comprobante</th>
                                    <th class="px-6 py-2.5">Registrado por</th>
                                    <th class="px-6 py-2.5 text-right">Monto (Bs.)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($cajaAbierta->egresos as $eg)
                                <tr>
                                    <td class="px-6 py-2.5 text-gray-400">{{ $eg->created_at->format('H:i') }}</td>
                                    <td class="px-6 py-2.5 font-medium text-white">{{ $eg->concepto }}</td>
                                    <td class="px-6 py-2.5 text-gray-400">{{ $eg->comprobante ?? 'S/N' }}</td>
                                    <td class="px-6 py-2.5 text-gray-400">{{ $eg->usuario->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-2.5 text-right font-bold text-rose-400">- Bs. {{ number_format($eg->monto, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @endif

            <!-- Historial de Cajas -->
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-800">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-gray-300">Historial de Turnos y Arqueos</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">Cajero</th>
                                <th class="px-6 py-3">Apertura</th>
                                <th class="px-6 py-3">Cierre</th>
                                <th class="px-6 py-3 text-right">Inicial (Bs.)</th>
                                <th class="px-6 py-3 text-right">Ventas (Bs.)</th>
                                <th class="px-6 py-3 text-right">Egresos (Bs.)</th>
                                <th class="px-6 py-3 text-right">Total Final (Bs.)</th>
                                <th class="px-6 py-3 text-center">Estado / Ticket</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($historialCajas as $caja)
                            @php
                                $egresosHist = $caja->egresos->sum('monto');
                                $saldoActualHist = ($caja->monto_inicial + $caja->total_ventas) - $egresosHist;
                            @endphp
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-white">{{ $caja->usuario->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3.5 text-xs text-gray-400">{{ $caja->fecha_apertura->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3.5 text-xs text-gray-400">{{ $caja->fecha_cierre ? $caja->fecha_cierre->format('d/m/Y H:i') : 'En curso' }}</td>
                                <td class="px-6 py-3.5 text-right">Bs. {{ number_format($caja->monto_inicial, 2) }}</td>
                                <td class="px-6 py-3.5 text-right text-emerald-400 font-semibold">Bs. {{ number_format($caja->total_ventas, 2) }}</td>
                                <td class="px-6 py-3.5 text-right text-rose-400">Bs. {{ number_format($egresosHist, 2) }}</td>
                                <td class="px-6 py-3.5 text-right font-bold text-amber-400">
                                    @if($caja->monto_final !== null)
                                        Bs. {{ number_format($caja->monto_final, 2) }}
                                    @else
                                        Bs. {{ number_format($saldoActualHist, 2) }}
                                        <span class="block text-[10px] font-normal text-gray-500">(En curso)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if($caja->estado === 'abierta')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Abierta</span>
                                    @else
                                        <a href="{{ route('admin.caja.cierre_ticket', $caja) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-gray-800 hover:bg-gray-700 text-amber-400 border border-gray-700 transition">
                                            <i class="fas fa-print"></i> Arqueo
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-6 text-center text-gray-500">Sin registros de caja anteriores.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- MODAL DE COBRO -->
        <div x-show="modalAbierto" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4">
            <div @click.away="modalAbierto = false"
                 class="bg-gray-900 border border-gray-700 rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl space-y-5">
                <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                    <h3 class="font-bold text-lg text-white flex items-center gap-2">
                        <i class="fas fa-cash-register text-emerald-400"></i>
                        <span>Cobrar <span x-text="pedidoCodigo" class="text-amber-400"></span> (<span x-text="pedidoMesa"></span>)</span>
                    </h3>
                    <button type="button" @click="modalAbierto = false" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <form :action="`/admin/caja/cobrar/${pedidoId}`" method="POST" class="space-y-4">
                    @csrf

                    <div class="bg-gray-950 border border-gray-800 rounded-xl p-4 flex items-center justify-between">
                        <span class="text-sm text-gray-400 font-medium">TOTAL A PAGAR:</span>
                        <span class="text-3xl font-extrabold text-emerald-400" x-text="'Bs. ' + totalCobrar.toFixed(2)"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Razón Social / Nombre</label>
                            <input type="text" name="cliente_razon_social" placeholder="SIN NOMBRE"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm uppercase focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">NIT / CI</label>
                            <input type="text" name="cliente_nit_ci" placeholder="0"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1">Método de Pago *</label>
                        <select name="metodo_pago" x-model="metodoPago" @change="ajustarMontoRecibido()"
                                class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                            <option value="efectivo">Efectivo (Bs.)</option>
                            <option value="qr">Transferencia QR Simple</option>
                            <option value="tarjeta">Tarjeta Débito / Crédito</option>
                            <option value="mixto">Pago Mixto</option>
                        </select>
                    </div>

                    <!-- Vista previa automática del QR Simple -->
                    <div x-show="metodoPago === 'qr'" x-transition x-cloak
                         class="bg-white rounded-xl p-4 text-center space-y-2 border-2 border-sky-500 shadow-lg">
                        <p class="text-xs font-extrabold text-gray-900 uppercase tracking-wide">
                            <i class="fas fa-qrcode text-sky-600 mr-1"></i> Escanear QR Simple — Restaurante SCZ
                        </p>
                        <img src="{{ asset('images/qr-restaurante.jpg') }}"
                             alt="QR Simple Restaurante SCZ"
                             class="w-44 h-44 mx-auto object-contain rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-700 font-bold">
                            Monto exacto a transferir: <span class="text-sky-700" x-text="'Bs. ' + totalCobrar.toFixed(2)"></span>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Monto Recibido (Bs.) *</label>
                            <input type="number" step="0.50" :min="totalCobrar" name="monto_recibido" x-model.number="montoRecibido" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-white font-bold text-base focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Cambio / Vuelto (Bs.)</label>
                            <div class="w-full rounded-lg bg-gray-950/60 border border-gray-800 px-3 py-2 text-amber-400 font-extrabold text-base"
                                 x-text="'Bs. ' + cambioCalculado.toFixed(2)"></div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <button type="button" @click="modalAbierto = false"
                                class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="montoRecibido < totalCobrar"
                                :class="montoRecibido < totalCobrar ? 'opacity-50 cursor-not-allowed' : 'hover:bg-emerald-500'"
                                class="px-6 py-2.5 bg-emerald-600 text-white font-bold rounded-lg text-sm shadow transition flex items-center gap-2">
                            <i class="fas fa-print"></i> Confirmar Cobro y Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DE EGRESO / GASTO MENOR -->
        @if($cajaAbierta)
        <div x-show="modalEgreso" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4">
            <div @click.away="modalEgreso = false"
                 class="bg-gray-900 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5">
                <h3 class="font-bold text-lg text-white flex items-center gap-2 border-b border-gray-800 pb-3">
                    <i class="fas fa-minus-circle text-amber-400"></i>
                    <span>Registrar Gasto / Salida de Efectivo</span>
                </h3>

                <form action="{{ route('admin.caja.egreso') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1">Concepto / Motivo del Gasto *</label>
                        <input type="text" name="concepto" required placeholder="Ej. Compra de bolsas de hielo y limones"
                               class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Monto (Bs.) *</label>
                            <input type="number" step="0.50" min="0.50" name="monto" required placeholder="0.00"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-white font-bold text-sm focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Nro. Recibo / Nota</label>
                            <input type="text" name="comprobante" placeholder="Opcional"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-gray-800">
                        <button type="button" @click="modalEgreso = false"
                                class="px-4 py-2 bg-gray-800 text-gray-300 rounded-lg text-sm">Cancelar</button>
                        <button type="submit"
                                class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold rounded-lg text-sm">
                            Guardar Egreso
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DE CIERRE DE CAJA -->
        <div x-show="modalCierre" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4">
            <div @click.away="modalCierre = false"
                 class="bg-gray-900 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5">
                <h3 class="font-bold text-lg text-white flex items-center gap-2 border-b border-gray-800 pb-3">
                    <i class="fas fa-lock text-rose-400"></i>
                    <span>Arqueo y Cierre de Turno</span>
                </h3>

                <form action="{{ route('admin.caja.cerrar', $cajaAbierta) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="bg-gray-950 border border-gray-800 rounded-xl p-4 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-400">
                            <span>Monto Inicial:</span>
                            <span class="text-white font-semibold">Bs. {{ number_format($cajaAbierta->monto_inicial, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Ventas Efectivo:</span>
                            <span class="text-emerald-400">Bs. {{ number_format($resumenMetodos['efectivo'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Ventas QR Simple:</span>
                            <span class="text-sky-400">Bs. {{ number_format($resumenMetodos['qr'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Ventas Tarjeta / Mixto:</span>
                            <span class="text-indigo-400">Bs. {{ number_format($resumenMetodos['tarjeta'] + $resumenMetodos['mixto'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-rose-400">
                            <span>(-) Egresos / Gastos:</span>
                            <span>- Bs. {{ number_format($totalEgresosTurno, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-base font-bold pt-2 border-t border-gray-800">
                            <span class="text-amber-400">Saldo Neto Cierre:</span>
                            <span class="text-amber-400">Bs. {{ number_format($saldoNetoCaja, 2) }}</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1">Observaciones de Arqueo (Opcional)</label>
                        <textarea name="observaciones" rows="2" placeholder="Sin novedades en el turno..."
                                  class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-200 text-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-gray-800">
                        <button type="button" @click="modalCierre = false"
                                class="px-4 py-2 bg-gray-800 text-gray-300 rounded-lg text-sm">Cancelar</button>
                        <button type="submit"
                                class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-lg text-sm">
                            Confirmar Cierre e Imprimir
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

    </div>

    @push('scripts')
    <script>
        function cajaCobro() {
            return {
                modalAbierto: false,
                modalEgreso: false,
                modalCierre: false,
                pedidoId: null,
                pedidoCodigo: '',
                pedidoMesa: '',
                totalCobrar: 0,
                metodoPago: 'efectivo',
                montoRecibido: 0,

                abrirModalCobro(id, codigo, mesa, total) {
                    this.pedidoId = id;
                    this.pedidoCodigo = codigo;
                    this.pedidoMesa = mesa;
                    this.totalCobrar = parseFloat(total);
                    this.metodoPago = 'efectivo';
                    this.montoRecibido = parseFloat(total);
                    this.modalAbierto = true;
                },

                ajustarMontoRecibido() {
                    if (this.metodoPago !== 'efectivo') {
                        this.montoRecibido = this.totalCobrar;
                    }
                },

                get cambioCalculado() {
                    return Math.max(0, this.montoRecibido - this.totalCobrar);
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
