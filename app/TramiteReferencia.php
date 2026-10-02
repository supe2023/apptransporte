<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteReferencia extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_referencia'; 
    
    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function children()
    {                              
        return $this->hasMany(TramiteReferencia::class, 'numero_emision','numero_emision_ref')->with(['children','remito_inicial.tipo_documento'])->isActive();
    }

    public function remito()
    {   
        return $this->belongsTo(TramiteRemito::class,'numero_emision','numero_emision')->where('estado_id','<>',5)->isActive();
    }
    
    public function remito_inicial()
    {   
        return $this->belongsTo(TramiteRemito::class,'numero_emision_ref','numero_emision')->isActive();
    }

    public function children2()
    {                              
        return $this->hasMany(TramiteReferencia::class, 'numero_emision_ref','numero_emision')->with(['children2','remito.tipo_documento'])->isActive();
    }
}
