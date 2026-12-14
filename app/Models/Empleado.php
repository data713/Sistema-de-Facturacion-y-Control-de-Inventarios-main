<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleado';
    protected $primaryKey = 'cod_empleado';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cod_empleado',
        'nombre',
        'apellido',
        'telefono',
        'direccion',
        'correo_electronico',
        'fecha_contratacion',
        'salario',
        'puesto',
    ];
}