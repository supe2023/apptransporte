<?php

namespace App;

use App\Traits\FechaTrait;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ResolucionPerdida extends Model
{
    use FechaTrait;

    protected $connection = 'sqlsrv_api';

    protected $table = 'resolucion_perdida';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }    

    public function getFecResolucionFormateadoAttribute()
    {
        return Carbon::parse($this->fec_resolucion)->format('d-m-Y');
    }

    public function getFechaTextAttribute()
    {
        return $this->getFechaDayMonthTextYear($this->fec_resolucion);
    }
}
