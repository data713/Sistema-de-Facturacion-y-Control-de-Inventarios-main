@extends('layouts.app')

@section('title', 'Devoluciones')

@section('content')
    <h2>Gestión de Devoluciones</h2>
    <p>Al registrar una devolución se valida la cantidad facturada y se repone automáticamente el stock del artículo.</p>

    @if ($errors->any())
        <div style="color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 12px 14px; border-radius: 6px; margin-bottom: 18px;">
            <strong>No se pudo registrar la devolución:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('devoluciones.store') }}">
        @csrf
        <div class="grid-form">
            <div class="field">
                <label>Nro. Factura</label>
                <input type="text" name="cod_detallefactura" value="{{ old('cod_detallefactura') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Artículo Facturado</label>
                <select name="cod_detallearticulo" required>
                    <option value="">Seleccione...</option>
                    @foreach ($detalles as $det)
                        <option value="{{ $det->cod_articulo }}" @selected(old('cod_detallearticulo') == $det->cod_articulo)>
                            Factura {{ $det->cod_factura }} — {{ $det->articulo->descripcion ?? 'Art. '.$det->cod_articulo }} (Facturado: {{ $det->cantidad }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Cantidad a Devolver</label>
                <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" required>
            </div>
            <div class="field">
                <label>Motivo (máx. 100 car.)</label>
                <input type="text" name="Motivo" value="{{ old('Motivo') }}" maxlength="100" required>
            </div>
            <div class="field">
                <label>Fecha Devolución (máx. 10 car.)</label>
                <input type="text" name="Fecha_devolucion" value="{{ old('Fecha_devolucion', date('Y-m-d')) }}" maxlength="10" required>
            </div>
        </div>
        <button type="submit">Registrar Devolución</button>
    </form>

    <h3 style="margin-top: 28px;">Devoluciones Registradas</h3>
    <table>
        <thead>
            <tr>
                <th>Factura</th>
                <th>Artículo</th>
                <th>Cantidad Devuelta</th>
                <th>Motivo</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($devoluciones as $dev)
                <tr>
                    <td>{{ $dev->cod_detallefactura }}</td>
                    <td>{{ $dev->articulo->descripcion ?? $dev->cod_detallearticulo }}</td>
                    <td><strong>{{ $dev->cantidad }}</strong></td>
                    <td>{{ $dev->Motivo }}</td>
                    <td>{{ $dev->Fecha_devolucion }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No hay devoluciones registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection