<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\FormaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::with(['cliente', 'formaPago', 'detalles.articulo'])
            ->orderBy('Nnm_factura', 'desc')
            ->get();
        $clientes = Cliente::orderBy('Nombres')->get();
        $formasPago = FormaPago::orderBy('Descripcion_formapago')->get();
        $articulos = Articulo::where('stock', '>', 0)->orderBy('descripcion')->get();

        return view('facturas.index', compact('facturas', 'clientes', 'formasPago', 'articulos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Nnm_factura' => 'required|string|max:20|unique:factura,Nnm_factura',
            'cod_cliente' => 'required|string|max:15|exists:cliente,Documento',
            'Nombre_empleado' => 'required|string|max:30',
            'Fecha_facturacion' => 'required|string|max:15',
            'cod_formapago' => 'required|integer|exists:forma_de_pago,id_formapago',
            'items' => 'required|array|min:1',
            'items.*.cod_articulo' => 'required|integer|exists:articulo,id_articulo',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $agrupados = [];
                foreach ($data['items'] as $item) {
                    $idArt = (int) $item['cod_articulo'];
                    $cant = (int) $item['cantidad'];
                    $agrupados[$idArt] = ($agrupados[$idArt] ?? 0) + $cant;
                }

                $subtotal = 0.00;
                $lineas = [];

                foreach ($agrupados as $idArt => $cantidadTotal) {
                    $articulo = Articulo::lockForUpdate()->findOrFail($idArt);

                    if ($articulo->stock < $cantidadTotal) {
                        throw new \RuntimeException(
                            "Stock insuficiente para '{$articulo->descripcion}' (disponible: {$articulo->stock}, solicitado: {$cantidadTotal})."
                        );
                    }

                    $totalLinea = round($articulo->precio_venta * $cantidadTotal, 2);
                    $subtotal += $totalLinea;

                    $lineas[] = [
                        'articulo' => $articulo,
                        'cantidad' => $cantidadTotal,
                        'total' => $totalLinea,
                    ];
                }

                $tasaImpuesto = 0.18;
                $igv = round($subtotal * $tasaImpuesto, 2);
                $totalFactura = round($subtotal + $igv, 2);

                Factura::create([
                    'Nnm_factura' => $data['Nnm_factura'],
                    'cod_cliente' => $data['cod_cliente'],
                    'Nombre_empleado' => $data['Nombre_empleado'],
                    'Fecha_facturacion' => $data['Fecha_facturacion'],
                    'cod_formapago' => (int) $data['cod_formapago'],
                    'IGV' => $igv,
                    'total_factura' => $totalFactura,
                ]);

                foreach ($lineas as $linea) {
                    DetalleFactura::create([
                        'cod_factura' => $data['Nnm_factura'],
                        'cod_articulo' => $linea['articulo']->id_articulo,
                        'cantidad' => $linea['cantidad'],
                        'total' => $linea['total'],
                    ]);

                    $linea['articulo']->decrement('stock', $linea['cantidad']);
                }
            });

            return redirect()->route('facturas.index')->with('success', 'Factura generada, impuestos calculados y stock actualizado.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function consultas(Request $request)
    {
        $filtroFactura = trim((string) $request->get('factura', ''));
        $filtroCliente = trim((string) $request->get('cliente', ''));

        $facturas = Factura::with(['cliente', 'formaPago', 'detalles.articulo'])
            ->when($filtroFactura !== '', function ($q) use ($filtroFactura) {
                $q->where('Nnm_factura', 'like', "%{$filtroFactura}%");
            })
            ->when($filtroCliente !== '', function ($q) use ($filtroCliente) {
                $q->where(function ($sub) use ($filtroCliente) {
                    $sub->where('cod_cliente', 'like', "%{$filtroCliente}%")
                        ->orWhereHas('cliente', function ($c) use ($filtroCliente) {
                            $c->where('Nombres', 'like', "%{$filtroCliente}%")
                                ->orWhere('Apellidos', 'like', "%{$filtroCliente}%");
                        });
                });
            })
            ->orderBy('Nnm_factura', 'desc')
            ->get();

        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])->orderBy('descripcion')->get();

        return view('consultas.index', compact('facturas', 'articulos', 'filtroFactura', 'filtroCliente'));
    }
}