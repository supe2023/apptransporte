<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FraccionamientoFile extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'fraccionamiento_file';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
