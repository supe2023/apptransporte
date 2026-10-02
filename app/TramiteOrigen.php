<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteOrigen extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_origen';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    const ID_INTERNO  =  1;
    const ID_EXTERNO =  2;  
}
