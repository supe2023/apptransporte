<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class PapeletaEstadoView extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'PapeletaEstadoView';
    
    protected $primaryKey = 'ID_PAPELETA';    

    public $timestamps = false;    
}
