<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SeguridadRole extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'seguridad_roles';
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    public function permissions()
    {
        return $this->belongsToMany(SeguridadPermission::class,'seguridad_role_has_permissions','role_id','permission_id');
    }
}
