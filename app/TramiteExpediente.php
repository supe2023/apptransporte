<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteExpediente extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_expediente';   
    
    protected $primaryKey = 'numero_secuencia';    

    public $keyType = 'string';

    public $incrementing = false;  

    public $timestamps = false;

    protected $guarded = [];

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }   
}
