<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteIndicacion extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_indicacion';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;    

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }    
}
