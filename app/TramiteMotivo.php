<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteMotivo extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_motivo';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';          

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
