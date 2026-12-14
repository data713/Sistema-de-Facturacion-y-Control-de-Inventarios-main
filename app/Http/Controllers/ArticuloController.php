<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])->orderBy('id_articulo', 'desc')->get();
        $tiposArticulo = TipoArticulo::orderBy('descripcion_articulo')->get();
        $proveedores = Proveedor::orderBy('Nombre_comercial')->get();

        return view('articulos.index', compact('articulos', 'tiposArticulo', 'proveedores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'required|string|max:30',
            'precio_venta' => 'required|integer|min:0',
            'precio_costo' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'cod_tipo_articulo' => 'required|integer|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|string|max:20|exists:proveedor,No_documento',
            'fecha_ingreso' => 'required|string|max:15',
        ]);

        Articulo::create($data);

        return redirect()->route('articulos.index')->with('success', 'Artículo registrado correctamente.');
    }

    public function updateStock(Request $request, Articulo $articulo)
    {
        $data = $request->validate([
            'modo' => 'required|in:agregar,fijar',
            'cantidad' => 'required|integer|min:0',
        ]);

        if ($data['modo'] === 'agregar') {
            $articulo->increment('stock', (int) $data['cantidad']);
        } else {
            $articulo->update(['stock' => (int) $data['cantidad']]);
        }

        return redirect()->route('articulos.index')->with('success', 'Stock actualizado correctamente.');
    }

    public function update(Request $request, Articulo $articulo)
    {
    $data = $request->validate([
        'descripcion' => 'required|string|max:30',
        'precio_venta' => 'required|integer|min:0',
        'precio_costo' => 'required|integer|min:0',
        'cod_tipo_articulo' => 'required|integer|exists:tipo_articulo,id_tipoarticulo',
        'cod_proveedor' => 'required|string|max:20|exists:proveedor,No_documento',
        'fecha_ingreso' => 'required|string|max:15',
    ]);

    $articulo->update($data);

    return redirect()->route('articulos.index')->with('success', 'Artículo actualizado correctamente.');
    }

    public function destroy(Articulo $articulo)
    {
        try {
            $articulo->delete();
            return redirect()->route('articulos.index')->with('success', 'Artículo eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('articulos.index')->with('error', 'No se puede eliminar el artículo porque ya fue facturado.');
        }
    }
}