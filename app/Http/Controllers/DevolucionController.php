<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::with('articulo')
            ->orderBy('cod_detallefactura', 'desc')
            ->get();

        $detalles = DetalleFactura::with('articulo')
            ->orderBy('cod_factura', 'desc')
            ->get();

        return view('devoluciones.index', compact('devoluciones', 'detalles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cod_detallefactura' => 'required|string|max:20',
            'cod_detallearticulo' => 'required|integer',
            'Motivo' => 'required|string|max:100',
            'Fecha_devolucion' => 'required|string|max:10',
            'cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $idArt = (int) $data['cod_detallearticulo'];
                $cantDev = (int) $data['cantidad'];

                $detalle = DetalleFactura::where('cod_factura', $data['cod_detallefactura'])
                    ->where('cod_articulo', $idArt)
                    ->first();

                if (!$detalle) {
                    throw new \RuntimeException('No existe ese artículo en la factura indicada.');
                }

                $yaDevuelto = (int) Devolucion::where('cod_detallefactura', $data['cod_detallefactura'])
                    ->where('cod_detallearticulo', $idArt)
                    ->sum('cantidad');

                if (($yaDevuelto + $cantDev) > (int) $detalle->cantidad) {
                    throw new \RuntimeException("La cantidad a devolver supera lo facturado ({$detalle->cantidad}).");
                }

                Devolucion::updateOrInsert(
                    [
                        'cod_detallefactura' => $data['cod_detallefactura'],
                        'cod_detallearticulo' => $idArt,
                    ],
                    [
                        'Motivo' => $data['Motivo'],
                        'Fecha_devolucion' => $data['Fecha_devolucion'],
                        'cantidad' => $yaDevuelto + $cantDev,
                    ]
                );

                Articulo::where('id_articulo', $idArt)->increment('stock', $cantDev);
            });

            return redirect()->route('devoluciones.index')->with('success', 'Devolución registrada y stock repuesto.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}