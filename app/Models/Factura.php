<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'Nnm_factura';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Nnm_factura',
        'cod_cliente',
        'Nombre_empleado',
        'Fecha_facturacion',
        'cod_formapago',
        'total_factura',
        'IGV',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cod_cliente', 'Documento');
    }

    public function formaPago()
    {
        return $this->belongsTo(FormaPago::class, 'cod_formapago', 'id_formapago');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class, 'cod_factura', 'Nnm_factura');
    }
}
