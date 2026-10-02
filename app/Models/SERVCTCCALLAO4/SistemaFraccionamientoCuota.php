<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SistemaFraccionamientoCuota extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.FRACCIONAMIENTO_CUOTA';   
    
    protected $primaryKey = 'ID_FRACCIONAMIENTO_CUOTA';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function getFecVencimientoFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_VENCIMIENTO)->format('d/m/Y');
    }

}
