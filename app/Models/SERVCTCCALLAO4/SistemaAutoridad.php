<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaAutoridad extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.AUTORIDAD';
    
    protected $primaryKey = 'ID_AUTORIDAD';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar',1);
    }
}
