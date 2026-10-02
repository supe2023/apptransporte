<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaFraccionamientoPapeleta extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.FRACCIONAMIENTO_PAPELETA';   
    
    protected $primaryKey = 'ID_FRACCIONAMIENTO_PAPELETA';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function sistema_papeleta()
    {
        return $this->belongsTo(SistemaPapeleta::class,'ID_PAPELETA','ID_PAPELETA')->where('INT_ELIMINAR',1);
    }

    public function sistema_fraccionamiento()
    {
        return $this->belongsTo(SistemaFraccionamiento::class,'ID_FRACCIONAMIENTO','ID_FRACCIONAMIENTO')->where('INT_ELIMINAR',1);
    }
}
