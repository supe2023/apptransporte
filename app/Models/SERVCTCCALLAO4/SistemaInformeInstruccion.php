<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;
use App\Traits\FechaTrait;

class SistemaInformeInstruccion extends Model
{
    use FechaTrait;
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.INFORME_INSTRUCCION';
    
    protected $primaryKey = 'ID_INFORME_INSTRUCCION';    

    public $timestamps = false;



    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }
    
    public function getFecPapeletaFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_INFORME)->format('d/m/Y');
    }  
    
    public function getFechaFormateada($value){

        return $this->getFechaDayMonthTextYear($this->FEC_INFORME);
    }


}
