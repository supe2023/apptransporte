<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaInfracionContenido extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.INFRACCION_CONTENIDO';
    
    protected $primaryKey = 'ID_INFRACCION_CONTENIDO';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }    
}
