@extends('layouts.app')

@section('titulo', 'Orden #' . $orden->id . ' · ' . $orden->vehiculo->placa)

@section('contenido')
    @php
        $esPersonalTaller = auth()->user()->tieneRol('administrador', 'tecnico_mecanico', 'encargado_ventas');
        $puedeCobrar = auth()->user()->tieneRol('administrador', 'encargado_ventas');
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>Orden #{{ $orden->id }} · {{ $orden->vehiculo->placa }}</h1>
        <div class="acciones">
            @if (auth()->user()->tieneRol('administrador') && $orden->estado === 'pendiente' && $orden->detalles->isEmpty() && $orden->pagos->isEmpty())
                <form method="POST" action="{{ route('ordenes.destroy', $orden) }}"
                      onsubmit="return confirm('¿Seguro que deseas eliminar la orden #{{ $orden->id }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="contrast">Eliminar orden</button>
                </form>
            @endif

            <a href="{{ route('ordenes.index') }}" role="button" class="secondary">Volver al listado</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Vehículo:</strong>
                    <a href="{{ route('vehiculos.show', $orden->vehiculo) }}">
                        {{ $orden->vehiculo->placa }} · {{ $orden->vehiculo->marca }} {{ $orden->vehiculo->modelo }}
                    </a>
                </p>
                <p><strong>Propietario:</strong>
                    @if ($esPersonalTaller)
                        <a href="{{ route('clientes.show', $orden->vehiculo->cliente) }}">
                            {{ $orden->vehiculo->cliente->apellidos }}, {{ $orden->vehiculo->cliente->nombres }}
                        </a>
                    @else
                        {{ $orden->vehiculo->cliente->apellidos }}, {{ $orden->vehiculo->cliente->nombres }}
                    @endif
                    (Tel: {{ $orden->vehiculo->cliente->telefono ?? 'Sin teléfono' }})
                </p>
                <p><strong>Ingreso:</strong> {{ $orden->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p><strong>Mano de obra:</strong> S/ {{ number_format((float) $orden->costo_mano_obra, 2) }}</p>
                <p><strong>Repuestos:</strong> S/ {{ number_format($subtotalRepuestos, 2) }}</p>
                <p><strong>Total orden:</strong> <strong>S/ {{ number_format((float) $orden->costo_total, 2) }}</strong></p>
                <p>
                    <strong>Pagado:</strong> S/ {{ number_format($totalPagado, 2) }} ·
                    <strong>Saldo:</strong>
                    @if ($saldoPendiente > 0)
                        <mark>S/ {{ number_format($saldoPendiente, 2) }}</mark>
                    @else
                        <strong>S/ 0.00 (Cancelado)</strong>
                    @endif
                </p>
            </div>
        </div>
    </article>

    <h2>1. Diagnóstico, trabajos realizados y estado</h2>

    @if ($esPersonalTaller)
        <form method="POST" novalidate action="{{ route('ordenes.update', $orden) }}">
            @csrf
            @method('PUT')

            <div class="grid">
                <div>
                    <label for="tecnico_id">Técnico asignado</label>
                    <select id="tecnico_id" name="tecnico_id" @error('tecnico_id') aria-invalid="true" @enderror>
                        <option value="">— Sin asignar —</option>
                        @foreach ($tecnicos as $tecnico)
                            <option value="{{ $tecnico->id }}"
                                @selected((string) old('tecnico_id', $orden->tecnico_id) === (string) $tecnico->id)>
                                {{ $tecnico->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('tecnico_id')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="estado">Estado de la orden *</label>
                    <select id="estado" name="estado" required @error('estado') aria-invalid="true" @enderror>
                        @foreach ($estados as $clave => $etiqueta)
                            <option value="{{ $clave }}"
                                @selected(old('estado', $orden->estado) === $clave)>
                                {{ $etiqueta }}
                            </option>
                        @endforeach
                    </select>
                    @error('estado')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="costo_mano_obra">Costo mano de obra (S/) *</label>
                    <input id="costo_mano_obra" name="costo_mano_obra" type="number" step="0.01" min="0" required
                           value="{{ old('costo_mano_obra', $orden->costo_mano_obra) }}"
                           @error('costo_mano_obra') aria-invalid="true" @enderror>
                    @error('costo_mano_obra')<small>{{ $message }}</small>@enderror
                </div>
            </div>

            <label for="falla_reportada">Falla reportada *</label>
            <textarea id="falla_reportada" name="falla_reportada" rows="2" required
                      @error('falla_reportada') aria-invalid="true" @enderror>{{ old('falla_reportada', $orden->falla_reportada) }}</textarea>
            @error('falla_reportada')<small>{{ $message }}</small>@enderror

            <div class="grid">
                <div>
                    <label for="diagnostico">Diagnóstico técnico</label>
                    <textarea id="diagnostico" name="diagnostico" rows="3"
                              placeholder="Resultado de la inspección técnica…"
                              @error('diagnostico') aria-invalid="true" @enderror>{{ old('diagnostico', $orden->diagnostico) }}</textarea>
                    @error('diagnostico')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="trabajos_realizados">Trabajos realizados</label>
                    <textarea id="trabajos_realizados" name="trabajos_realizados" rows="3"
                              placeholder="Detalle de reparaciones efectuadas…"
                              @error('trabajos_realizados') aria-invalid="true" @enderror>{{ old('trabajos_realizados', $orden->trabajos_realizados) }}</textarea>
                    @error('trabajos_realizados')<small>{{ $message }}</small>@enderror
                </div>
            </div>

            <button type="submit">Guardar cambios de la orden</button>
        </form>
    @else
        <article>
            <div class="grid">
                <p><strong>Técnico asignado:</strong> {{ $orden->tecnico?->name ?? 'Sin asignar' }}</p>
                <p><strong>Estado actual:</strong> <mark>{{ $orden->etiquetaEstado() }}</mark></p>
            </div>
            <p><strong>Falla reportada:</strong> {{ $orden->falla_reportada }}</p>
            <p><strong>Diagnóstico técnico:</strong> {{ $orden->diagnostico ?: 'Pendiente de evaluación' }}</p>
            <p><strong>Trabajos realizados:</strong> {{ $orden->trabajos_realizados ?: 'Aún sin registrar' }}</p>
        </article>
    @endif

    <hr>

    <h2>2. Repuestos e insumos utilizados ({{ $orden->detalles->count() }})</h2>

    @if ($esPersonalTaller && $orden->estado !== 'entregada')
        <form method="POST" novalidate action="{{ route('ordenes.detalles.store', $orden) }}">
            @csrf
            <div class="grid">
                <div>
                    <label for="producto_id">Repuesto / Producto *</label>
                    <select id="producto_id" name="producto_id" required @error('producto_id') aria-invalid="true" @enderror>
                        <option value="">— Selecciona un repuesto con stock —</option>
                        @foreach ($productosDisponibles as $prod)
                            <option value="{{ $prod->id }}" @selected((string) old('producto_id') === (string) $prod->id)>
                                {{ $prod->codigo }} · {{ $prod->nombre }} (S/ {{ number_format((float) $prod->precio_venta, 2) }} · Stock: {{ $prod->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('producto_id')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="cantidad">Cantidad *</label>
                    <input id="cantidad" name="cantidad" type="number" min="1" required
                           value="{{ old('cantidad', 1) }}"
                           @error('cantidad') aria-invalid="true" @enderror>
                    @error('cantidad')<small>{{ $message }}</small>@enderror
                </div>

                <div style="display:flex; align-items:end;">
                    <button type="submit">+ Agregar repuesto</button>
                </div>
            </div>
        </form>
    @endif

    @if ($orden->detalles->isEmpty())
        <p>Aún no se han agregado repuestos a esta orden.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unit.</th>
                    <th>Subtotal</th>
                    @if ($esPersonalTaller && $orden->estado !== 'entregada')
                        <th></th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($orden->detalles as $detalle)
                    <tr>
                        <td><strong>{{ $detalle->producto->codigo }}</strong></td>
                        <td>{{ $detalle->producto->nombre }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                        <td><strong>S/ {{ number_format($detalle->subtotal(), 2) }}</strong></td>
                        @if ($esPersonalTaller && $orden->estado !== 'entregada')
                            <td>
                                <form method="POST"
                                      action="{{ route('ordenes.detalles.destroy', [$orden, $detalle]) }}"
                                      onsubmit="return confirm('¿Quitar {{ $detalle->producto->nombre }} y devolver {{ $detalle->cantidad }} unidad(es) al inventario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="secondary">Quitar</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>3. Pagos registrados ({{ $orden->pagos->count() }})</h2>

    @if ($puedeCobrar && $saldoPendiente > 0)
        <form method="POST" novalidate action="{{ route('ordenes.pagos.store', $orden) }}">
            @csrf
            <div class="grid">
                <div>
                    <label for="monto">Monto a pagar (S/) *</label>
                    <input id="monto" name="monto" type="number" step="0.01" min="0.01"
                           max="{{ number_format($saldoPendiente, 2, '.', '') }}" required
                           value="{{ old('monto', number_format($saldoPendiente, 2, '.', '')) }}"
                           @error('monto') aria-invalid="true" @enderror>
                    @error('monto')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="metodo_pago">Método de pago *</label>
                    <select id="metodo_pago" name="metodo_pago" required @error('metodo_pago') aria-invalid="true" @enderror>
                        @foreach ($metodosPago as $clave => $etiqueta)
                            <option value="{{ $clave }}" @selected(old('metodo_pago', 'efectivo') === $clave)>
                                {{ $etiqueta }}
                            </option>
                        @endforeach
                    </select>
                    @error('metodo_pago')<small>{{ $message }}</small>@enderror
                </div>

                <div style="display:flex; align-items:end;">
                    <button type="submit">Registrar pago</button>
                </div>
            </div>
        </form>
    @endif

    @if ($orden->pagos->isEmpty())
        <p>No hay pagos registrados para esta orden.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Método de pago</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orden->pagos as $pago)
                    <tr>
                        <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                        <td>{{ $pago->etiquetaMetodo() }}</td>
                        <td><strong>S/ {{ number_format((float) $pago->monto, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection