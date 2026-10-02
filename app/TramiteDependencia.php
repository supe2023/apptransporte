<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteDependencia extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_dependencia';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public $keyType = 'string';

    const ID_MP = '00012';
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado()
    {
        return $this->belongsTo(TramiteEmpleado::class);
    }    

    public function tipo_documento()
    {
        return $this->belongsToMany(TramiteTipoDocumento::class,'tramite_tipo_documento_dependencia','dependencia_id','tipo_documento_id');
    }

    public function children()
    {                           
        return $this->hasMany(TramiteDependencia::class, 'codigo_padre','id');
    }
}
