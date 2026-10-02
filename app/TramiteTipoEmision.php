<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteTipoEmision extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_tipo_emision';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    const ID_INSTITUCION  =  '01';
    const ID_ENTIDAD_PUBLICA =  '02';
    const ID_CUIDADANO =  '03';
    const ID_PERSONA_JURIDICA =  '04';
}
