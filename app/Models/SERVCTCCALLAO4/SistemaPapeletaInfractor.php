<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;
use App\Traits\FechaTrait;

class SistemaPapeletaInfractor extends Model
{
    use FechaTrait;
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA_INFRACTOR';
    
    protected $primaryKey = 'ID_PAPELETA_INFRACTOR';    

    public $timestamps = false;


    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }
    


}
