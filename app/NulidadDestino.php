<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NulidadDestino extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'nulidad_destino';   
    
    protected $primaryKey = 'numero_emision';

    public $timestamps = false;

    public $keyType = 'string';

    public $incrementing = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado_destino()
    {
        return $this->belongsTo(ApelacionEmpleado::class,'empleado_des_id','id');
    }

    public function dependencia()
    {
        return $this->belongsTo(ApelacionDependencia::class);
    }

    public function estado()
    {
        return $this->belongsTo(ApelacionEstado::class)->where('tabla','DESTINO_NULIDAD');
    }

    public function remito()
    {
        return $this->belongsTo(NulidadRemito::class,'numero_emision','numero_emision');
    }

    public function tipo_documento()
    {
        return $this->belongsTo(ApelacionTipoDocumento::class);
    }  

    public function nulidad_proceso()
    {
        return $this->belongsTo(NulidadProceso::class,'numero_emision','numero_emision');
    }
}
