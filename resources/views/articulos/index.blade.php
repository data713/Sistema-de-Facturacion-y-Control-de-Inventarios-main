@extends('layouts.app')

@section('title', 'Artículos y Stock')

@section('content')
    <h2>Gestión de Artículos e Inventario</h2>

    <h3>Registrar Artículo</h3>
    <form method="POST" action="{{ route('articulos.store') }}">
        @csrf
        <div class="grid-form">
            <div class="field">
                <label>Descripción</label>
                <input type="text" name="descripcion" value="{{ old('descripcion') }}" maxlength="30" required>
            </div>
            <div class="field">
                <label>Tipo de Artículo</label>
                <select name="cod_tipo_articulo" required>
                    <option value="">Seleccione...</option>
                    @foreach ($tiposArticulo as $tipo)
                        <option value="{{ $tipo->id_tipoarticulo }}">{{ $tipo->descripcion_articulo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Proveedor</label>
                <select name="cod_proveedor" required>
                    <option value="">Seleccione...</option>
                    @foreach ($proveedores as $prov)
                        <option value="{{ $prov->No_documento }}">{{ $prov->Nombre_comercial }} ({{ $prov->No_documento }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Precio Costo</label>
                <input type="number" name="precio_costo" value="{{ old('precio_costo', 0) }}" min="0" required>
            </div>
            <div class="field">
                <label>Precio Venta</label>
                <input type="number" name="precio_venta" value="{{ old('precio_venta', 0) }}" min="0" required>
            </div>
            <div class="field">
                <label>Stock Inicial</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
            </div>
            <div class="field">
                <label>Fecha Ingreso</label>
                <input type="text" name="fecha_ingreso" value="{{ old('fecha_ingreso', date('Y-m-d')) }}" maxlength="15" required>
            </div>
        </div>
        <button type="submit">Guardar Artículo</button>
    </form>

    <h3 style="margin-top: 28px;">Listado de Artículos y Actualización de Stock</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th>Proveedor</th>
                <th>Costo</th>
                <th>Venta</th>
                <th>Stock</th>
                <th>Actualizar Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articulos as $art)
                <tr>
                    <td>{{ $art->id_articulo }}</td>
                    <td>{{ $art->descripcion }}</td>
                    <td>{{ $art->tipoArticulo->descripcion_articulo ?? $art->cod_tipo_articulo }}</td>
                    <td>{{ $art->proveedor->Nombre_comercial ?? $art->cod_proveedor }}</td>
                    <td>{{ $art->precio_costo }}</td>
                    <td>{{ $art->precio_venta }}</td>
                    <td><strong>{{ $art->stock }}</strong></td>
                    <td>
                        <form method="POST" action="{{ route('articulos.stock', $art->id_articulo) }}" style="display: flex; gap: 6px; align-items: center;">
                            @csrf
                            <select name="modo" required>
                                <option value="agregar">+ Sumar</option>
                                <option value="fijar">= Fijar</option>
                            </select>
                            <input type="number" name="cantidad" min="0" value="1" style="width: 75px;" required>
                            <button type="submit">Aplicar</button>
                        </form>
                    </td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button type="button"
                                onclick="editarArticulo(
                                    '{{ $art->id_articulo }}',
                                    @js($art->descripcion),
                                    '{{ $art->precio_costo }}',
                                    '{{ $art->precio_venta }}',
                                    '{{ $art->cod_tipo_articulo }}',
                                    @js($art->cod_proveedor),
                                    @js($art->fecha_ingreso)
                                )">Editar</button>

                            <form method="POST" action="{{ route('articulos.destroy', $art->id_articulo) }}" onsubmit="return confirm('¿Eliminar artículo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">No hay artículos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div id="panel-editar-articulo" style="display: none; margin-top: 24px; padding: 16px; border: 1px solid #94a3b8; border-radius: 6px; background: #f8fafc;">
        <h3>Editar Artículo (#<span id="edit-art-id-label"></span>)</h3>
        <form id="form-editar-articulo" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="grid-form">
                <div class="field">
                    <label>Descripción</label>
                    <input type="text" name="descripcion" id="edit-art-desc" maxlength="30" required>
                </div>
                <div class="field">
                    <label>Tipo de Artículo</label>
                    <select name="cod_tipo_articulo" id="edit-art-tipo" required>
                        @foreach ($tiposArticulo as $tipo)
                            <option value="{{ $tipo->id_tipoarticulo }}">{{ $tipo->descripcion_articulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Proveedor</label>
                    <select name="cod_proveedor" id="edit-art-prov" required>
                        @foreach ($proveedores as $prov)
                            <option value="{{ $prov->No_documento }}">{{ $prov->Nombre_comercial }} ({{ $prov->No_documento }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Precio Costo</label>
                    <input type="number" name="precio_costo" id="edit-art-costo" min="0" required>
                </div>
                <div class="field">
                    <label>Precio Venta</label>
                    <input type="number" name="precio_venta" id="edit-art-venta" min="0" required>
                </div>
                <div class="field">
                    <label>Fecha Ingreso</label>
                    <input type="text" name="fecha_ingreso" id="edit-art-fecha" maxlength="15" required>
                </div>
            </div>
            <button type="submit">Actualizar Artículo</button>
            <button type="button" onclick="document.getElementById('panel-editar-articulo').style.display='none'" style="background: #64748b;">Cancelar</button>
        </form>
    </div>

    <script>
        function editarArticulo(id, desc, costo, venta, tipo, prov, fecha) {
            document.getElementById('panel-editar-articulo').style.display = 'block';
            document.getElementById('edit-art-id-label').textContent = id;
            document.getElementById('form-editar-articulo').action = `{{ url('/articulos') }}/${encodeURIComponent(id)}`;
            document.getElementById('edit-art-desc').value = desc;
            document.getElementById('edit-art-costo').value = costo;
            document.getElementById('edit-art-venta').value = venta;
            document.getElementById('edit-art-tipo').value = tipo;
            document.getElementById('edit-art-prov').value = prov;
            document.getElementById('edit-art-fecha').value = fecha;
            document.getElementById('panel-editar-articulo').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endsection