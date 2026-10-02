<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionSubTipoDocumento extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_sub_tipo_documento';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';        

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
