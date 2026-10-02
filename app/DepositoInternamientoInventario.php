<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepositoInternamientoInventario extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'deposito_internamiento_inventario';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false; 

    public function item()
    {
        return $this->belongsTo(Detalle::class,'inventario_id','id');
    }

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }
}
