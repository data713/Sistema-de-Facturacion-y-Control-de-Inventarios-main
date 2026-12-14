@extends('layouts.app')

@section('title', 'Consultas')

@section('content')
    <h2>Consultas de Facturación e Inventario</h2>

    <form method="GET" action="{{ route('consultas.index') }}" class="grid-form" style="align-items: end;">
        <div class="field">
            <label>Buscar por Nro. de Factura</label>
            <input type="text" name="factura" value="{{ $filtroFactura }}" placeholder="Ej: F001-0001">
        </div>
        <div class="field">
            <label>Buscar por Cliente (Doc. o Nombre)</label>
            <input type="text" name="cliente" value="{{ $filtroCliente }}" placeholder="Ej: 45678912 o Ana">
        </div>
        <div>
            <button type="submit">Consultar</button>
            <a href="{{ route('consultas.index') }}" style="margin-left: 8px;">Limpiar</a>
        </div>
    </form>

    <h3>Resultado de Facturas</h3>
    <table>
        <thead>
            <tr>
                <th>Nro. Factura</th>
                <th>Documento Cliente</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Forma de Pago</th>
                <th>IGV</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($facturas as $fac)
                <tr>
                    <td>{{ $fac->Nnm_factura }}</td>
                    <td>{{ $fac->cod_cliente }}</td>
                    <td>{{ $fac->cliente->Nombres ?? '' }} {{ $fac->cliente->Apellidos ?? '' }}</td>
                    <td>{{ $fac->Fecha_facturacion }}</td>
                    <td>{{ $fac->formaPago->Descripcion_formapago ?? $fac->cod_formapago }}</td>
                    <td>{{ number_format((float) $fac->IGV, 2) }}</td>
                    <td><strong>{{ number_format((float) $fac->total_factura, 2) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="7">No se encontraron facturas con ese criterio.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="margin-top: 28px;">Estado Actual del Inventario</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Artículo</th>
                <th>Tipo</th>
                <th>Proveedor</th>
                <th>Precio Venta</th>
                <th>Stock Actual</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articulos as $art)
                <tr>
                    <td>{{ $art->id_articulo }}</td>
                    <td>{{ $art->descripcion }}</td>
                    <td>{{ $art->tipoArticulo->descripcion_articulo ?? $art->cod_tipo_articulo }}</td>
                    <td>{{ $art->proveedor->Nombre_comercial ?? $art->cod_proveedor }}</td>
                    <td>{{ number_format((float) $art->precio_venta, 2) }}</td>
                    <td><strong>{{ $art->stock }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="6">No hay artículos en inventario.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection