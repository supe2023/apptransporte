<?php

namespace App\Models\Saitt;

use Illuminate\Database\Eloquent\Model;

class Papeleta extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'PAPELETA';   
    
    protected $primaryKey = 'ID_PAPELETA';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR','<>',0);
    }
}
