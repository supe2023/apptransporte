<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionPeriodo extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_periodo';   
    
    protected $primaryKey = 'periodo';

    public $timestamps = false;

    public $keyType = 'string';
}
