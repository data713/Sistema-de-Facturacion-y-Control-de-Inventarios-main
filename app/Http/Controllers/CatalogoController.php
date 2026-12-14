<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Ciudad;
use App\Models\FormaPago;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        return view('catalogos.index', [
            'tiposDocumento' => TipoDocumento::orderBy('Descripcion')->get(),
            'ciudades' => Ciudad::orderBy('Nombre_ciudad')->get(),
            'tiposArticulo' => TipoArticulo::orderBy('descripcion_articulo')->get(),
            'formasPago' => FormaPago::orderBy('Descripcion_formapago')->get(),
        ]);
    }

    public function storeTipoDocumento(Request $request)
    {
        $data = $request->validate([
            'Descripcion' => 'required|string|max:10',
        ]);

        TipoDocumento::firstOrCreate($data);

        return back()->with('success', 'Tipo de documento agregado.');
    }

    public function storeCiudad(Request $request)
    {
        $data = $request->validate([
            'Nombre_ciudad' => 'required|string|max:20',
        ]);

        Ciudad::firstOrCreate($data);

        return back()->with('success', 'Ciudad agregada.');
    }

    public function storeTipoArticulo(Request $request)
    {
        $data = $request->validate([
            'descripcion_articulo' => 'required|string|max:20',
        ]);

        TipoArticulo::firstOrCreate($data);

        return back()->with('success', 'Tipo de artículo agregado.');
    }

    public function storeFormaPago(Request $request)
    {
        $data = $request->validate([
            'Descripcion_formapago' => 'required|string|max:20',
        ]);

        FormaPago::firstOrCreate($data);

        return back()->with('success', 'Forma de pago agregada.');
    }

    public function updateTipoDocumento(Request $request, $id)
{
    $data = $request->validate([
        'Descripcion' => 'required|string|max:10',
    ]);

    $item = TipoDocumento::findOrFail($id);
    $item->update($data);

    return back()->with('success', 'Tipo de documento actualizado.');
}

public function updateCiudad(Request $request, $id)
{
    $data = $request->validate([
        'Nombre_ciudad' => 'required|string|max:20',
    ]);

    $item = Ciudad::findOrFail($id);
    $item->update($data);

    return back()->with('success', 'Ciudad actualizada.');
}

public function updateTipoArticulo(Request $request, $id)
{
    $data = $request->validate([
        'descripcion_articulo' => 'required|string|max:20',
    ]);

    $item = TipoArticulo::findOrFail($id);
    $item->update($data);

    return back()->with('success', 'Tipo de artículo actualizado.');
}

public function updateFormaPago(Request $request, $id)
{
    $data = $request->validate([
        'Descripcion_formapago' => 'required|string|max:20',
    ]);

    $item = FormaPago::findOrFail($id);
    $item->update($data);

    return back()->with('success', 'Forma de pago actualizada.');
}
}