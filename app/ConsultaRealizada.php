<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsultaRealizada extends Model
{
    // use SoftDeletes;
    
    protected $table  = 'deposito_apictc_consultas_realizadas';
}
