<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionTipoDocumento extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_tipo_documento';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';

    const ID_MEMORANDUM = '002';
    const ID_INFORME = '001';
    const ID_RESOLUCION = '003';
    const ID_OTROS = '004';
    const ID_RESOLUCION_FISICO = '005';
    const ID_CARTA = '006';
    const ID_MEMORANDO_FISICO = '007';
    const ID_CARTA_FISICO = '008';

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
