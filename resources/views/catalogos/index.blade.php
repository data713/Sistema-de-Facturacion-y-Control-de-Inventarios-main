@extends('layouts.app')

@section('title', 'Catálogos')

@section('content')
    <h2>Administración de Catálogos</h2>
    <p>Agrega o corrige los valores base para que aparezcan en los formularios de Clientes, Proveedores, Artículos y Facturas.</p>

    <div class="grid-form">
        <form method="POST" action="{{ route('catalogos.tipo_documento.store') }}" style="border: 1px solid #cbd5e1; padding: 14px; border-radius: 6px;">
            @csrf
            <h3>Tipo de Documento</h3>
            <div class="field">
                <label>Descripción (Ej: DNI, RUC)</label>
                <input type="text" name="Descripcion" maxlength="10" required>
            </div>
            <button type="submit" style="margin-top: 10px;">Agregar</button>
            <ul style="margin-top: 12px; padding-left: 18px;">
                @foreach ($tiposDocumento as $item)
                    <li style="margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <span>{{ $item->Descripcion }}</span>
                        <button type="button"
                            onclick="editarCatalogo('tipo_documento', '{{ $item->id_tipo_documento }}', @js($item->Descripcion), 'Tipo de Documento', 'Descripcion', 10)">
                            Editar
                        </button>
                    </li>
                @endforeach
            </ul>
        </form>

        <form method="POST" action="{{ route('catalogos.ciudad.store') }}" style="border: 1px solid #cbd5e1; padding: 14px; border-radius: 6px;">
            @csrf
            <h3>Ciudad</h3>
            <div class="field">
                <label>Nombre de Ciudad</label>
                <input type="text" name="Nombre_ciudad" maxlength="20" required>
            </div>
            <button type="submit" style="margin-top: 10px;">Agregar</button>
            <ul style="margin-top: 12px; padding-left: 18px;">
                @foreach ($ciudades as $item)
                    <li style="margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <span>{{ $item->Nombre_ciudad }}</span>
                        <button type="button"
                            onclick="editarCatalogo('ciudad', '{{ $item->Codigo_ciudad }}', @js($item->Nombre_ciudad), 'Ciudad', 'Nombre_ciudad', 20)">
                            Editar
                        </button>
                    </li>
                @endforeach
            </ul>
        </form>

        <form method="POST" action="{{ route('catalogos.tipo_articulo.store') }}" style="border: 1px solid #cbd5e1; padding: 14px; border-radius: 6px;">
            @csrf
            <h3>Tipo de Artículo</h3>
            <div class="field">
                <label>Descripción</label>
                <input type="text" name="descripcion_articulo" maxlength="20" required>
            </div>
            <button type="submit" style="margin-top: 10px;">Agregar</button>
            <ul style="margin-top: 12px; padding-left: 18px;">
                @foreach ($tiposArticulo as $item)
                    <li style="margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <span>{{ $item->descripcion_articulo }}</span>
                        <button type="button"
                            onclick="editarCatalogo('tipo_articulo', '{{ $item->id_tipoarticulo }}', @js($item->descripcion_articulo), 'Tipo de Artículo', 'descripcion_articulo', 20)">
                            Editar
                        </button>
                    </li>
                @endforeach
            </ul>
        </form>

        <form method="POST" action="{{ route('catalogos.forma_pago.store') }}" style="border: 1px solid #cbd5e1; padding: 14px; border-radius: 6px;">
            @csrf
            <h3>Forma de Pago</h3>
            <div class="field">
                <label>Descripción (Ej: Efectivo, Tarjeta)</label>
                <input type="text" name="Descripcion_formapago" maxlength="20" required>
            </div>
            <button type="submit" style="margin-top: 10px;">Agregar</button>
            <ul style="margin-top: 12px; padding-left: 18px;">
                @foreach ($formasPago as $item)
                    <li style="margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <span>{{ $item->Descripcion_formapago }}</span>
                        <button type="button"
                            onclick="editarCatalogo('forma_pago', '{{ $item->id_formapago }}', @js($item->Descripcion_formapago), 'Forma de Pago', 'Descripcion_formapago', 20)">
                            Editar
                        </button>
                    </li>
                @endforeach
            </ul>
        </form>
    </div>

    <div id="panel-editar-catalogo" style="display: none; margin-top: 24px; padding: 16px; border: 1px solid #94a3b8; border-radius: 6px; background: #f8fafc;">
        <h3>Editar <span id="edit-cat-titulo"></span></h3>
        <form id="form-editar-catalogo" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="field" style="max-width: 340px;">
                <label id="edit-cat-label">Valor</label>
                <input type="text" id="edit-cat-input" name="" required>
            </div>
            <div style="margin-top: 12px; display: flex; gap: 8px;">
                <button type="submit">Actualizar</button>
                <button type="button" onclick="document.getElementById('panel-editar-catalogo').style.display='none'" style="background: #64748b;">Cancelar</button>
            </div>
        </form>
    </div>

    <script>
        const rutasCatalogo = {
            tipo_documento: "{{ url('/catalogos/tipos-documento') }}",
            ciudad: "{{ url('/catalogos/ciudades') }}",
            tipo_articulo: "{{ url('/catalogos/tipos-articulo') }}",
            forma_pago: "{{ url('/catalogos/formas-pago') }}",
        };

        function editarCatalogo(tipo, id, valor, titulo, campoNombre, maxLen) {
            document.getElementById('panel-editar-catalogo').style.display = 'block';
            document.getElementById('edit-cat-titulo').textContent = titulo;
            document.getElementById('edit-cat-label').textContent = titulo;

            const input = document.getElementById('edit-cat-input');
            input.name = campoNombre;
            input.maxLength = maxLen;
            input.value = valor;

            document.getElementById('form-editar-catalogo').action = `${rutasCatalogo[tipo]}/${encodeURIComponent(id)}`;
            document.getElementById('panel-editar-catalogo').scrollIntoView({ behavior: 'smooth' });
            input.focus();
        }
    </script>
@endsection