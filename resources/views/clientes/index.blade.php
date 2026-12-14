@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <h2>Gestión de Clientes</h2>

    @if ($errors->any())
        <div style="color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 12px 14px; border-radius: 6px; margin-bottom: 18px;">
            <strong>No se pudo guardar o actualizar el registro:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('clientes.index') }}" style="margin-bottom: 20px; display: flex; gap: 8px;">
        <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por documento, nombre o apellido...">
        <button type="submit">Buscar</button>
        @if ($buscar !== '')
            <a href="{{ route('clientes.index') }}" style="align-self: center;">Limpiar</a>
        @endif
    </form>

    <h3>Registrar Cliente</h3>
    <form method="POST" action="{{ route('clientes.store') }}">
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
                <label>Documento</label>
                <input type="text" name="Documento" value="{{ old('Documento') }}" maxlength="15" required>
            </div>
            <div class="field">
                <label>Nombres</label>
                <input type="text" name="Nombres" value="{{ old('Nombres') }}" maxlength="30" required>
            </div>
            <div class="field">
                <label>Apellidos</label>
                <input type="text" name="Apellidos" value="{{ old('Apellidos') }}" maxlength="30" required>
            </div>
            <div class="field">
                <label>Dirección</label>
                <input type="text" name="Direccion" value="{{ old('Direccion') }}" maxlength="20" required>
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
                <input type="text" name="Telefono" value="{{ old('Telefono') }}" maxlength="20" required>
            </div>
        </div>
        <button type="submit">Guardar Cliente</button>
    </form>

    <h3 style="margin-top: 28px;">Listado de Clientes</h3>
    <table>
        <thead>
            <tr>
                <th>Documento</th>
                <th>Tipo</th>
                <th>Nombres y Apellidos</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->Documento }}</td>
                    <td>{{ $cliente->tipoDocumento->Descripcion ?? $cliente->cod_tipo_documento }}</td>
                    <td>{{ $cliente->Nombres }} {{ $cliente->Apellidos }}</td>
                    <td>{{ $cliente->Direccion }}</td>
                    <td>{{ $cliente->ciudad->Nombre_ciudad ?? $cliente->cod_ciudad }}</td>
                    <td>{{ $cliente->Telefono }}</td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button type="button"
                                onclick="editarCliente(
                                    '{{ $cliente->Documento }}',
                                    '{{ $cliente->cod_tipo_documento }}',
                                    @js($cliente->Nombres),
                                    @js($cliente->Apellidos),
                                    @js($cliente->Direccion),
                                    '{{ $cliente->cod_ciudad }}',
                                    @js($cliente->Telefono)
                                )">Editar</button>

                            <form method="POST" action="{{ route('clientes.destroy', $cliente->Documento) }}" onsubmit="return confirm('¿Eliminar cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No hay clientes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div id="panel-editar-cliente" style="display: none; margin-top: 24px; padding: 16px; border: 1px solid #94a3b8; border-radius: 6px; background: #f8fafc;">
        <h3>Editar Cliente (<span id="edit-cli-doc-label"></span>)</h3>
        <form id="form-editar-cliente" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="grid-form">
                <div class="field">
                    <label>Tipo de Documento</label>
                    <select name="cod_tipo_documento" id="edit-cli-tipo" required>
                        @foreach ($tiposDocumento as $tipo)
                            <option value="{{ $tipo->id_tipo_documento }}">{{ $tipo->Descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Nombres</label>
                    <input type="text" name="Nombres" id="edit-cli-nombres" maxlength="30" required>
                </div>
                <div class="field">
                    <label>Apellidos</label>
                    <input type="text" name="Apellidos" id="edit-cli-apellidos" maxlength="30" required>
                </div>
                <div class="field">
                    <label>Dirección</label>
                    <input type="text" name="Direccion" id="edit-cli-direccion" maxlength="20" required>
                </div>
                <div class="field">
                    <label>Ciudad</label>
                    <select name="cod_ciudad" id="edit-cli-ciudad" required>
                        @foreach ($ciudades as $ciudad)
                            <option value="{{ $ciudad->Codigo_ciudad }}">{{ $ciudad->Nombre_ciudad }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Teléfono</label>
                    <input type="text" name="Telefono" id="edit-cli-telefono" maxlength="20" required>
                </div>
            </div>
            <button type="submit">Actualizar Cliente</button>
            <button type="button" onclick="document.getElementById('panel-editar-cliente').style.display='none'" style="background: #64748b;">Cancelar</button>
        </form>
    </div>

    <script>
        function editarCliente(doc, tipo, nombres, apellidos, direccion, ciudad, telefono) {
            document.getElementById('panel-editar-cliente').style.display = 'block';
            document.getElementById('edit-cli-doc-label').textContent = doc;
            document.getElementById('form-editar-cliente').action = `{{ url('/clientes') }}/${encodeURIComponent(doc)}`;
            document.getElementById('edit-cli-tipo').value = tipo;
            document.getElementById('edit-cli-nombres').value = nombres;
            document.getElementById('edit-cli-apellidos').value = apellidos;
            document.getElementById('edit-cli-direccion').value = direccion;
            document.getElementById('edit-cli-ciudad').value = ciudad;
            document.getElementById('edit-cli-telefono').value = telefono;
            document.getElementById('panel-editar-cliente').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endsection