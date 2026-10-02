<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteReferenciaAdicional extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_referencia_adicional';   
    
    protected $primaryKey = 'id';        

    public $incrementing = false; 
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
    
    public function remito()
    {
        return $this->belongsTo(TramiteRemito::class,'numero_emision_ref','numero_emision')->isActive();
    }

    public function apelacion()
    {
        return $this->belongsTo(ApelacionRemito::class,'numero_emision_ref','numero_emision')->isActive();
    }
}
