<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrdenLiberacion extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'DEPOSITO_OrdenLiberacion';   
    
    protected $primaryKey = 'id_itemorden';    

    public $timestamps = false;    

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function scopeHaveMonto($query)
    {
        return $query->where('monto','<>',null);
    }

    public function parametro()
    {
        return $this->belongsTo(Parametro::class,'cod_orden','itemgrupo')->where('grupodatos','REQULI');
    }    
}
