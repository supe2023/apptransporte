<?php

namespace App\Models\SERVCTCCALLAO4;

use App\ApelacionReclamoProcesado;
use Illuminate\Database\Eloquent\Model;

class ReclamoPendienteView extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'ReclamoPendienteView';
    
    protected $primaryKey = 'id_reclamo_papeleta';

    public $timestamps = false;        

    public $incrementing = false;    

    protected $casts = [
        'papeleta' => 'string',        
    ];

    public $appends = ['reclamo_procesado','ruta_archivo'];

    public function getReclamoProcesadoAttribute(){

        return ApelacionReclamoProcesado::find($this->id_reclamo_papeleta);
    }

    public function getRutaArchivoAttribute(){
        
        return 'http://wrklwunuastkgfjiwe.ctccallao.com.pe/consolidado/'.$this->papeleta.'.pdf';        
    }
}