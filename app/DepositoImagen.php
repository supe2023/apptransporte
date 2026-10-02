<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepositoImagen extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'DEPOSITO_imagenes';   
    
    protected $primaryKey = 'itemimagen';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','<>',0);
    }

    public function parametro()
    {
        return $this->belongsTo(Parametro::class,'cod_orden','itemgrupo')->where('grupodatos','REQULI');
    }
}
