@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
    <h2>Panel Principal - Sistema de Facturación y Control de Inventarios</h2>
    <p>Bienvenido, <strong>{{ auth()->user()->name ?? 'Usuario' }}</strong>.</p>

    <div class="grid-form" style="margin-top: 20px;">
        <a href="{{ route('clientes.index') }}" style="text-decoration: none; color: inherit; border: 1px solid #cbd5e1; padding: 16px; border-radius: 6px; display: block;">
            <div>Clientes</div>
            <h3 style="margin: 6px 0 0;">{{ number_format((int) ($totalClientes ?? 0)) }}</h3>
        </a>
        <a href="{{ route('proveedores.index') }}" style="text-decoration: none; color: inherit; border: 1px solid #cbd5e1; padding: 16px; border-radius: 6px; display: block;">
            <div>Proveedores</div>
            <h3 style="margin: 6px 0 0;">{{ number_format((int) ($totalProveedores ?? 0)) }}</h3>
        </a>
        <a href="{{ route('articulos.index') }}" style="text-decoration: none; color: inherit; border: 1px solid #cbd5e1; padding: 16px; border-radius: 6px; display: block;">
            <div>Artículos</div>
            <h3 style="margin: 6px 0 0;">{{ number_format((int) ($totalArticulos ?? 0)) }}</h3>
        </a>
        <a href="{{ route('facturas.index') }}" style="text-decoration: none; color: inherit; border: 1px solid #cbd5e1; padding: 16px; border-radius: 6px; display: block;">
            <div>Facturas emitidas</div>
            <h3 style="margin: 6px 0 0;">{{ number_format((int) ($totalFacturas ?? 0)) }}</h3>
        </a>
        <a href="{{ route('devoluciones.index') }}" style="text-decoration: none; color: inherit; border: 1px solid #cbd5e1; padding: 16px; border-radius: 6px; display: block;">
            <div>Devoluciones</div>
            <h3 style="margin: 6px 0 0;">{{ number_format((int) ($totalDevoluciones ?? 0)) }}</h3>
        </a>
    </div>
@endsection