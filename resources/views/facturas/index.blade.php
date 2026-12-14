@extends('layouts.app')

@section('title', 'Facturación')

@section('content')
    <h2>Proceso de Facturación (Venta)</h2>
    <p>El impuesto (18%) y el total de la factura se calculan automáticamente al guardar, descontando el stock disponible.</p>

    @if ($errors->any())
        <div style="color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 12px 14px; border-radius: 6px; margin-bottom: 18px;">
            <strong>No se pudo emitir la factura:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('facturas.store') }}">
        @csrf
        <div class="grid-form">
            <div class="field">
                <label>Número de Factura</label>
                <input type="text" name="Nnm_factura" value="{{ old('Nnm_factura') }}" maxlength="20" placeholder="Ej: F001-0001" required>
            </div>
            <div class="field">
                <label>Cliente</label>
                <select name="cod_cliente" required>
                    <option value="">Seleccione cliente...</option>
                    @foreach ($clientes as $cli)
                        <option value="{{ $cli->Documento }}" @selected(old('cod_cliente') == $cli->Documento)>
                            {{ $cli->Documento }} - {{ $cli->Nombres }} {{ $cli->Apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Empleado</label>
                <input type="text" name="Nombre_empleado" value="{{ old('Nombre_empleado', auth()->user()->name ?? '') }}" maxlength="30" required>
            </div>
            <div class="field">
                <label>Fecha Facturación</label>
                <input type="text" name="Fecha_facturacion" value="{{ old('Fecha_facturacion', date('Y-m-d')) }}" maxlength="15" required>
            </div>
            <div class="field">
                <label>Forma de Pago</label>
                <select name="cod_formapago" required>
                    <option value="">Seleccione...</option>
                    @foreach ($formasPago as $fp)
                        <option value="{{ $fp->id_formapago }}" @selected(old('cod_formapago') == $fp->id_formapago)>
                            {{ $fp->Descripcion_formapago }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <h3>Artículos de la Factura</h3>
        <div id="items-container">
            <div class="grid-form item-row" style="align-items: end;">
                <div class="field">
                    <label>Artículo (Stock disponible)</label>
                    <select name="items[0][cod_articulo]" required>
                        <option value="">Seleccione artículo...</option>
                        @foreach ($articulos as $art)
                            <option value="{{ $art->id_articulo }}" @selected(old('items.0.cod_articulo') == $art->id_articulo)>
                                {{ $art->descripcion }} — S/ {{ number_format((float) $art->precio_venta, 2) }} (Stock: {{ $art->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Cantidad</label>
                    <input type="number" name="items[0][cantidad]" min="1" value="{{ old('items.0.cantidad', 1) }}" required>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 18px; display: flex; gap: 10px;">
            <button type="button" onclick="agregarFila()" style="background: #475569;">+ Agregar otro artículo</button>
            <button type="submit">Emitir Factura</button>
        </div>
    </form>

    <h3 style="margin-top: 28px;">Facturas Emitidas</h3>
    <table>
        <thead>
            <tr>
                <th>Nro. Factura</th>
                <th>Cliente</th>
                <th>Empleado</th>
                <th>Fecha</th>
                <th>Forma Pago</th>
                <th>IGV</th>
                <th>Total Factura</th>
                <th>Detalle</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($facturas as $fac)
                <tr>
                    <td><strong>{{ $fac->Nnm_factura }}</strong></td>
                    <td>{{ $fac->cliente->Nombres ?? '' }} {{ $fac->cliente->Apellidos ?? $fac->cod_cliente }}</td>
                    <td>{{ $fac->Nombre_empleado }}</td>
                    <td>{{ $fac->Fecha_facturacion }}</td>
                    <td>{{ $fac->formaPago->Descripcion_formapago ?? $fac->cod_formapago }}</td>
                    <td>{{ number_format((float) $fac->IGV, 2) }}</td>
                    <td><strong>{{ number_format((float) $fac->total_factura, 2) }}</strong></td>
                    <td>
                        @foreach ($fac->detalles as $det)
                            <div>• {{ $det->articulo->descripcion ?? $det->cod_articulo }} (x{{ $det->cantidad }}) = {{ number_format((float) $det->total, 2) }}</div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay facturas registradas todavía.</td></tr>
            @endforelse
        </tbody>
    </table>

    @php
        $articulosJs = [];
        foreach ($articulos as $art) {
            $articulosJs[] = [
                'id' => $art->id_articulo,
                'texto' => $art->descripcion . ' — S/ ' . number_format((float) $art->precio_venta, 2) . ' (Stock: ' . $art->stock . ')',
            ];
        }
    @endphp

    <script>
        let filaIndex = 1;
        const articulosLista = json($articulosJs);

        function construirOpcionesArticulos() {
            return articulosLista
                .map((art) => `<option value="${art.id}">${art.texto}</option>`)
                .join('');
        }

        function agregarFila() {
            const container = document.getElementById('items-container');
            const div = document.createElement('div');
            div.className = 'grid-form item-row';
            div.style.alignItems = 'end';
            div.innerHTML = `
                <div class="field">
                    <label>Artículo (Stock disponible)</label>
                    <select name="items[${filaIndex}][cod_articulo]" required>
                        <option value="">Seleccione artículo...</option>
                        ${construirOpcionesArticulos()}
                    </select>
                </div>
                <div class="field">
                    <label>Cantidad</label>
                    <input type="number" name="items[${filaIndex}][cantidad]" min="1" value="1" required>
                </div>
            `;
            container.appendChild(div);
            filaIndex++;
        }
    </script>
@endsection