<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaUbigeo extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.UBIGEO';
    
    protected $primaryKey = 'ID_UBIGEO';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar',1);
    }    
}
