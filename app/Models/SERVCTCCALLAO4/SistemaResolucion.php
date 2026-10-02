<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\FechaTrait;

class SistemaResolucion extends Model
{
    use FechaTrait;
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.RESOLUCION';
    
    protected $primaryKey = 'ID_RESOLUCION';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar',1);
    }

    public function getFecResolucionFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_RESOLUCION)->format('d/m/Y');
    }

    public function sistema_resolucion_papeleta()
    {
        return $this->hasOne(SistemaResolucionPapeleta::class,'ID_RESOLUCION','ID_RESOLUCION');
    }

    public function getNroResolucionFormateadoAttribute()
    {
        return $this->NRO_RESOLUCION.'-MPC-GGTU/GTT';
    }

    public function getFechaFormateada($value){

        return $this->getFechaDayMonthTextYear($this->FEC_RESOLUCION);
    }
}
