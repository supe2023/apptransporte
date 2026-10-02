<?php

namespace App;

use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use Illuminate\Database\Eloquent\Model;

class FraccionamientoContacto extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'fraccionamiento_contacto';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;    
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function getPapeletaAttribute()
    {
        return SistemaPapeleta::find($this->id_papeleta);
    }
}
