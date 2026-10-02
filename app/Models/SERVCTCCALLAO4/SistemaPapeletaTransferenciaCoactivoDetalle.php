<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaPapeletaTransferenciaCoactivoDetalle extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA_TRANSFERENCIA_COACTIVO_DETALLE';
    
    protected $primaryKey = 'ID_PAPELETA_TRANSFERENCIA_COACTIVO_DETALLE';   

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }
}
