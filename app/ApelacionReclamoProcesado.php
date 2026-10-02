<?php

namespace App;

use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\Models\SERVCTCCALLAO4\SistemaResolucionPapeleta;
use Illuminate\Database\Eloquent\Model;

class ApelacionReclamoProcesado extends Model
{    
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_reclamo_procesado';   
    
    protected $primaryKey = 'id_reclamo_papeleta';    

    public $incrementing = false;  
    
    public $timestamps = false;

    protected $casts = [
        'papeleta' => 'string',        
    ];  
    
    
    public function sistemaReclamo()
    {
        return $this->belongsTo(SistemaReclamo::class, 'id_reclamo', 'ID_RECLAMO');
    }
}
