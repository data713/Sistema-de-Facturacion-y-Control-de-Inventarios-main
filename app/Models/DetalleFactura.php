<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleFactura extends Model
{
    protected $table = 'detalle_factura';
    protected $primaryKey = 'cod_factura';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cod_factura',
        'cod_articulo',
        'cantidad',
        'total',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'cod_factura', 'Nnm_factura');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'cod_articulo', 'id_articulo');
    }
}
