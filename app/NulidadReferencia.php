<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NulidadReferencia extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'nulidad_referencia'; 
    
    public $timestamps = false;

    public function children()
    {                              
        return $this->hasMany(NulidadReferencia::class, 'numero_emision','numero_emision_ref')->with(['children','remito_inicial.tipo_documento']);
    }

    public function remito()
    {   
        return $this->belongsTo(NulidadRemito::class,'numero_emision','numero_emision')->where('estado_id','<>',5);
    }
    
    public function remito_inicial()
    {   
        return $this->belongsTo(NulidadRemito::class,'numero_emision_ref','numero_emision');
    }

    public function children2()
    {                              
        return $this->hasMany(NulidadRemito::class, 'numero_emision_ref','numero_emision')->with(['children2','remito.tipo_documento']);
    }    
}
