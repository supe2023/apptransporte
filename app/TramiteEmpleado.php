<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteEmpleado extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_empleado';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';

    public $incrementing = false;
    
    public $appends = ['nombre_completo'];

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function dependencia()
    {
        return $this->belongsTo(TramiteDependencia::class)->isActive();
    }

    public function getNombreCompletoAttribute()
    {
        return $this->nombres.' '.$this->apellido_paterno.' '.$this->apellido_materno;
    }   
    
    public function bandeja()
    {
        return $this->belongsToMany(TramiteDependencia::class,'tramite_empleado_dependencia','empleado_id','dependencia_id');
    }
}
