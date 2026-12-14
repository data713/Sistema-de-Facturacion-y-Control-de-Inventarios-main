<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->get('buscar', ''));

        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($sub) use ($buscar) {
                    $sub->where('No_documento', 'like', "%{$buscar}%")
                        ->orWhere('Nombre', 'like', "%{$buscar}%")
                        ->orWhere('Apellido', 'like', "%{$buscar}%")
                        ->orWhere('Nombre_comercial', 'like', "%{$buscar}%")
                        ->orWhere('direccion', 'like', "%{$buscar}%")
                        ->orWhere('Telefono', 'like', "%{$buscar}%")
                        ->orWhereHas('tipoDocumento', function ($t) use ($buscar) {
                            $t->where('Descripcion', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('ciudad', function ($c) use ($buscar) {
                            $c->where('Nombre_ciudad', 'like', "%{$buscar}%");
                        });
                });
            })
            ->orderBy('Nombre_comercial')
            ->get();

        $tiposDocumento = TipoDocumento::orderBy('Descripcion')->get();
        $ciudades = Ciudad::orderBy('Nombre_ciudad')->get();

        return view('proveedores.index', compact('proveedores', 'tiposDocumento', 'ciudades', 'buscar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'No_documento' => 'required|string|max:20|unique:proveedor,No_documento',
            'cod_tipo_documento' => 'required|integer|exists:tipo_de_documento,id_tipo_documento',
            'Nombre' => 'required|string|max:20',
            'Apellido' => 'required|string|max:20',
            'Nombre_comercial' => 'required|string|max:20',
            'direccion' => 'required|string|max:20',
            'cod_ciudad' => 'required|integer|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|string|max:15',
        ]);

        Proveedor::create($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado correctamente.');
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $data = $request->validate([
            'cod_tipo_documento' => 'required|integer|exists:tipo_de_documento,id_tipo_documento',
            'Nombre' => 'required|string|max:20',
            'Apellido' => 'required|string|max:20',
            'Nombre_comercial' => 'required|string|max:20',
            'direccion' => 'required|string|max:20',
            'cod_ciudad' => 'required|integer|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|string|max:15',
        ]);

        $proveedor->update($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        try {
            $proveedor->delete();
            return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('proveedores.index')->with('error', 'No se puede eliminar el proveedor porque tiene artículos asociados.');
        }
    }
}