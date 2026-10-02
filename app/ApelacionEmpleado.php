<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionEmpleado extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_empleado';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';
    
    public $appends = ['nombre_completo'];

    protected $hidden = ['firma'];

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }    

    public function dependencia()
    {
        return $this->belongsTo(ApelacionDependencia::class);
    }    

    public function getNombreCompletoAttribute()
    {
        return $this->nombres.' '.$this->apellido_paterno.' '.$this->apellido_materno;
    }
}
