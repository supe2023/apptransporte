<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteGrupoDocumento extends Model
{

    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_grupo_documento';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    const ID_INSTITUCION  =  1;
    const ID_PERSONAL  =  2;
    const ID_MP  =  3;
}
