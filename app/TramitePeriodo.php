<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramitePeriodo extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_periodo';   
    
    protected $primaryKey = 'periodo';

    public $timestamps = false;

    public $keyType = 'string';
}
