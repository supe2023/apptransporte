<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteEmpleadoDependencia extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_empleado_dependencia';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
