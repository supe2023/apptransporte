<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionTipoDocumentoDependencia extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_tipo_documento_dependencia';       

    public $timestamps = false;

    public $keyType = 'string';   
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
