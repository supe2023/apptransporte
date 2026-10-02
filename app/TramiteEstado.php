<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteEstado extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_estado';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';

    const ID_REMITO_ESTADO_PROYECTO = 5;
    const ID_REMITO_ESTADO_DESPACHO = 7;         
    const ID_REMITO_ESTADO_EMITIDO = 0; 
    const ID_REMITO_ESTADO_ANULADO = 9;
    const ID_REMITO_ESTADO_RECIBIDO = 2;    
    
    const ID_REMITO_ESTADOS_ATENCION = [5,0,9];
    const ID_REMITO_ESTADOS_ELABORACION = [5,9];
    const ID_REMITO_ESTADOS_RECEPCION = [0,3,9];

    const ID_DESTINO_ESTADO_NO_LEIDO = 0;
    const ID_DESTINO_ESTADO_RECIBIDO = 1;
    const ID_DESTINO_ESTADO_ATENDIDO = 2;
    const ID_DESTINO_ESTADO_ARCHIVADO = 3;
    const ID_DESTINO_ESTADO_DERIVADO = 4;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
