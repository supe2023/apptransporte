<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaResolucionPapeleta extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.RESOLUCION_PAPELETA';
    
    protected $primaryKey = 'ID_RESOLUCION_PAPELETA';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar',1);
    }

    public function resolucion()
    {
        return $this->belongsTo(SistemaResolucion::class,'ID_RESOLUCION','ID_RESOLUCION')->where('INT_ELIMINAR',1);
    }

    public function sistema_papeleta()
    {
        return $this->belongsTo(SistemaPapeleta::class,'ID_PAPELETA','ID_PAPELETA')->where('INT_ELIMINAR',1);
    }
}
