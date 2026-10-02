<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Parametro extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tbm_registroparametros';    

    protected $casts = [
        'itemgrupo'=>'string'
    ];

    public function scopeIsActive($query)
    {
        return $query->where('int_delete','=',1);
    }
    
}
