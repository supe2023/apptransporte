<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionReferencia extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_referencia'; 
    
    public $timestamps = false;

    public function children()
    {                              
        return $this->hasMany(ApelacionReferencia::class, 'numero_emision','numero_emision_ref')->with(['children','remito_inicial.tipo_documento'])->where('int_eliminar','=',1);
    }

    public function remito()
    {   
        return $this->belongsTo(ApelacionRemito::class,'numero_emision','numero_emision')->where('estado_id','<>',5);
    }
    
    public function remito_inicial()
    {   
        return $this->belongsTo(ApelacionRemito::class,'numero_emision_ref','numero_emision');
    }

    public function children2()
    {                              
        return $this->hasMany(ApelacionReferencia::class, 'numero_emision_ref','numero_emision')->with(['children2','remito.tipo_documento'])->where('int_eliminar','=',1);
    }    

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }


}
