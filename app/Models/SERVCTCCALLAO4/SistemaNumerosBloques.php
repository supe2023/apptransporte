<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaNumerosBloques extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.NUMEROS_BLOQUES';
    
    protected $primaryKey = 'ID_NUMEROS_BLOQUES';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }     
}
