<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionDependencia extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_dependencia';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado()
    {
        return $this->belongsTo(ApelacionEmpleado::class);
    }

    public function tipo_documento()
    {
        return $this->belongsToMany(ApelacionTipoDocumento::class,'apelacion_tipo_documento_dependencia','dependencia_id','tipo_documento_id');
    }
}
