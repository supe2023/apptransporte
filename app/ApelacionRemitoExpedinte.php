<?php

namespace App;

use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use Illuminate\Database\Eloquent\Model;

class ApelacionRemitoExpedinte extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_remito_expediente';   
    
    protected $primaryKey = 'id';  
    
    public $timestamps = false;

    public $appends = ['expediente'];

    public function getExpedienteAttribute()
    {
        return SistemaReclamoPapeleta::with('sistema_reclamo')->where('id_reclamo_papeleta',$this->id_reclamo_papeleta)->first();        
    }
}
