<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaNotificacionDocumentos extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.NOTIFICACION_DOCUMENTOS';
    
    protected $primaryKey = 'ID_NOTIFICACION_DOCUMENTOS';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

}
