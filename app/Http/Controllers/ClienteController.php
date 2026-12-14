<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->get('buscar', ''));

        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('Documento', 'like', "%{$buscar}%")
                        ->orWhere('Nombres', 'like', "%{$buscar}%")
                        ->orWhere('Apellidos', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('Nombres')
            ->get();

        $tiposDocumento = TipoDocumento::orderBy('Descripcion')->get();
        $ciudades = Ciudad::orderBy('Nombre_ciudad')->get();

        return view('clientes.index', compact('clientes', 'tiposDocumento', 'ciudades', 'buscar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Documento' => 'required|string|max:15|unique:cliente,Documento',
            'cod_tipo_documento' => 'required|integer|exists:tipo_de_documento,id_tipo_documento',
            'Nombres' => 'required|string|max:30',
            'Apellidos' => 'required|string|max:30',
            'Direccion' => 'required|string|max:20',
            'cod_ciudad' => 'required|integer|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|string|max:20',
        ]);

        Cliente::create($data);

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'cod_tipo_documento' => 'required|integer|exists:tipo_de_documento,id_tipo_documento',
            'Nombres' => 'required|string|max:30',
            'Apellidos' => 'required|string|max:30',
            'Direccion' => 'required|string|max:20',
            'cod_ciudad' => 'required|integer|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|string|max:20',
        ]);

        $cliente->update($data);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('clientes.index')->with('error', 'No se puede eliminar el cliente porque tiene facturas asociadas.');
        }
    }
}