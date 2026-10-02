<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaPapeletaElectronica extends Model
{
    
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA_ELECTRONICA';
    
    protected $primaryKey = 'ID_PAPELETA_ELECTRONICA';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }
}
