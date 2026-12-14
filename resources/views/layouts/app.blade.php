<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Facturación e Inventario')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f6fa; color: #222; }
        nav { background: #1e293b; color: #fff; padding: 12px 24px; display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
        nav a { color: #e2e8f0; text-decoration: none; font-size: 14px; padding: 6px 10px; border-radius: 4px; }
        nav a:hover, nav a.nav-active { background: #334155; color: #fff; font-weight: bold; }
        .container { max-width: 1150px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; }
        input, select { padding: 7px 9px; border: 1px solid #94a3b8; border-radius: 4px; }
        button { padding: 7px 14px; border: none; border-radius: 4px; background: #2563eb; color: #fff; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; }
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .field { display: flex; flex-direction: column; gap: 4px; }
        .field label { font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>
    <nav>
        <strong>Facturación &amp; Inventario</strong>
        <a href="{{ route('dashboard') }}" @class(['nav-active' => request()->routeIs('dashboard')])>Inicio</a>
        <a href="{{ route('clientes.index') }}" @class(['nav-active' => request()->routeIs('clientes.*')])>Clientes</a>
        <a href="{{ route('proveedores.index') }}" @class(['nav-active' => request()->routeIs('proveedores.*')])>Proveedores</a>
        <a href="{{ route('articulos.index') }}" @class(['nav-active' => request()->routeIs('articulos.*')])>Artículos / Stock</a>
        <a href="{{ route('facturas.index') }}" @class(['nav-active' => request()->routeIs('facturas.*')])>Facturar</a>
        <a href="{{ route('devoluciones.index') }}" @class(['nav-active' => request()->routeIs('devoluciones.*')])>Devoluciones</a>
        <a href="{{ route('consultas.index') }}" @class(['nav-active' => request()->routeIs('consultas.*')])>Consultas</a>
        <a href="{{ route('catalogos.index') }}" @class(['nav-active' => request()->routeIs('catalogos.*')])>Catálogos</a>

        <form method="POST" action="{{ route('logout') }}" style="margin-left: auto;">
            @csrf
            <button type="submit" class="btn-danger">Salir</button>
        </form>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-err">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>