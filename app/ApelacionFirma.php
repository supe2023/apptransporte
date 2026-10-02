<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApelacionFirma extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_firma';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;
}
