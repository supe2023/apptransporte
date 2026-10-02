<?php

namespace App;

use App\Models\SERVCTCCALLAO4\SistemaResolucionPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use Illuminate\Database\Eloquent\Model;

class NulidadProceso extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'nulidad_proceso';   
    
    protected $primaryKey = 'numero_emision';    

    public $incrementing = false;  
    
    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    protected $casts = [
        'papeleta' => 'string',        
    ];    
}
