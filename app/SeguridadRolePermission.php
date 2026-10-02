<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SeguridadRolePermission extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'seguridad_role_has_permissions';   
    
    protected $primaryKey = 'id';

    public $timestamps = false;
}
