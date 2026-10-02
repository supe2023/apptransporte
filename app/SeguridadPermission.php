<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SeguridadPermission extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'seguridad_permissions';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;
}