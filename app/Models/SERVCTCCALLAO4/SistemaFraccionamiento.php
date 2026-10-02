<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaFraccionamiento extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.FRACCIONAMIENTO';   
    
    protected $primaryKey = 'ID_FRACCIONAMIENTO';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function sistema_fraccionamiento_cuota()
    {
        return $this->hasMany(SistemaFraccionamientoCuota::class,'ID_FRACCIONAMIENTO','ID_FRACCIONAMIENTO');
        // ->where('INT_ELIMINAR',1);
    }

    public function sistema_fraccionamiento_papeleta()
    {
        return $this->belongsTo(SistemaFraccionamientoPapeleta::class,'ID_FRACCIONAMIENTO','ID_FRACCIONAMIENTO')->where('INT_ELIMINAR',1);
    }

}
