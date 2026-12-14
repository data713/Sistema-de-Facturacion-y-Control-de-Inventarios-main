@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
    <h2>Gestión de Proveedores</h2>

    <form method="GET" action="{{ route('proveedores.index') }}" style="margin-bottom: 20px; display: flex; gap: 8px;">
        <input type="text" name="buscar" value="{{ $buscar ?? '' }}" placeholder="Buscar por documento, nombre o razón comercial...">
        <button type="submit">Buscar</button>
        @if (!empty($buscar))
            <a href="{{ route('proveedores.index') }}" style="align-self: center;">Limpiar</a>
        @endif
    </form>

    <h3>Registrar Proveedor</h3>
    <form method="POST" action="{{ route('proveedores.store') }}">
        @csrf
        <div class="grid-form">
            <div class="field">
                <label>Tipo de Documento</label>
                <select name="cod_tipo_documento" required>
                    <option value="">Seleccione...</option>
                    @foreach ($tiposDocumento as $tipo)
                        <option value="{{ $tipo->id_tipo_documento }}" @selected(old('cod_tipo_documento') == $tipo->id_tipo_documento)>
                            {{ $tipo->Descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>No. Documento</label>
                <input type="text" name="No_documento" value="{{ old('No_documento') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Nombre</label>
                <input type="text" name="Nombre" value="{{ old('Nombre') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Apellido</label>
                <input type="text" name="Apellido" value="{{ old('Apellido') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Nombre Comercial</label>
                <input type="text" name="Nombre_comercial" value="{{ old('Nombre_comercial') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion') }}" maxlength="20" required>
            </div>
            <div class="field">
                <label>Ciudad</label>
                <select name="cod_ciudad" required>
                    <option value="">Seleccione...</option>
                    @foreach ($ciudades as $ciudad)
                        <option value="{{ $ciudad->Codigo_ciudad }}" @selected(old('cod_ciudad') == $ciudad->Codigo_ciudad)>
                            {{ $ciudad->Nombre_ciudad }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Teléfono</label>
                <input type="text" name="Telefono" value="{{ old('Telefono') }}" maxlength="15" required>
            </div>
        </div>
        <button type="submit">Guardar Proveedor</button>
    </form>

    <h3 style="margin-top: 28px;">Listado de Proveedores</h3>
    <table>
        <thead>
            <tr>
                <th>No. Documento</th>
                <th>Tipo</th>
                <th>Nombre y Apellido</th>
                <th>Nombre Comercial</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->No_documento }}</td>
                    <td>{{ $proveedor->tipoDocumento->Descripcion ?? $proveedor->cod_tipo_documento }}</td>
                    <td>{{ $proveedor->Nombre }} {{ $proveedor->Apellido }}</td>
                    <td>{{ $proveedor->Nombre_comercial }}</td>
                    <td>{{ $proveedor->direccion }}</td>
                    <td>{{ $proveedor->ciudad->Nombre_ciudad ?? $proveedor->cod_ciudad }}</td>
                    <td>{{ $proveedor->Telefono }}</td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button type="button"
                                onclick="editarProveedor(
                                    @js($proveedor->No_documento),
                                    '{{ $proveedor->cod_tipo_documento }}',
                                    @js($proveedor->Nombre),
                                    @js($proveedor->Apellido),
                                    @js($proveedor->Nombre_comercial),
                                    @js($proveedor->direccion),
                                    '{{ $proveedor->cod_ciudad }}',
                                    @js($proveedor->Telefono)
                                )">Editar</button>

                            <form method="POST" action="{{ route('proveedores.destroy', $proveedor->No_documento) }}" onsubmit="return confirm('¿Eliminar proveedor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div id="panel-editar-proveedor" style="display: none; margin-top: 24px; padding: 16px; border: 1px solid #94a3b8; border-radius: 6px; background: #f8fafc;">
        <h3>Editar Proveedor (<span id="edit-prov-doc-label"></span>)</h3>
        <form id="form-editar-proveedor" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="grid-form">
                <div class="field">
                    <label>Tipo de Documento</label>
                    <select name="cod_tipo_documento" id="edit-prov-tipo" required>
                        @foreach ($tiposDocumento as $tipo)
                            <option value="{{ $tipo->id_tipo_documento }}">{{ $tipo->Descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Nombre</label>
                    <input type="text" name="Nombre" id="edit-prov-nombre" maxlength="20" required>
                </div>
                <div class="field">
                    <label>Apellido</label>
                    <input type="text" name="Apellido" id="edit-prov-apellido" maxlength="20" required>
                </div>
                <div class="field">
                    <label>Nombre Comercial</label>
                    <input type="text" name="Nombre_comercial" id="edit-prov-comercial" maxlength="20" required>
                </div>
                <div class="field">
                    <label>Dirección</label>
                    <input type="text" name="direccion" id="edit-prov-direccion" maxlength="20" required>
                </div>
                <div class="field">
                    <label>Ciudad</label>
                    <select name="cod_ciudad" id="edit-prov-ciudad" required>
                        @foreach ($ciudades as $ciudad)
                            <option value="{{ $ciudad->Codigo_ciudad }}">{{ $ciudad->Nombre_ciudad }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Teléfono</label>
                    <input type="text" name="Telefono" id="edit-prov-telefono" maxlength="15" required>
                </div>
            </div>
            <button type="submit">Actualizar Proveedor</button>
            <button type="button" onclick="document.getElementById('panel-editar-proveedor').style.display='none'" style="background: #64748b;">Cancelar</button>
        </form>
    </div>

    <script>
        function editarProveedor(doc, tipo, nombre, apellido, comercial, direccion, ciudad, telefono) {
            document.getElementById('panel-editar-proveedor').style.display = 'block';
            document.getElementById('edit-prov-doc-label').textContent = doc;
            document.getElementById('form-editar-proveedor').action = `{{ url('/proveedores') }}/${encodeURIComponent(doc)}`;
            document.getElementById('edit-prov-tipo').value = tipo;
            document.getElementById('edit-prov-nombre').value = nombre;
            document.getElementById('edit-prov-apellido').value = apellido;
            document.getElementById('edit-prov-comercial').value = comercial;
            document.getElementById('edit-prov-direccion').value = direccion;
            document.getElementById('edit-prov-ciudad').value = ciudad;
            document.getElementById('edit-prov-telefono').value = telefono;
            document.getElementById('panel-editar-proveedor').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endsection