<?php
namespace App\Traits;

use App\ApelacionDependencia;
use App\ApelacionCorrelativo;

trait CorrelativoTrait {

    public $longitudNroDoc = 5;    

    public function getEmpleadoIdByDependencia($id){
        
        $dependencia = ApelacionDependencia::find($id);

        return $dependencia->empleado_id;
    }

    public function getSiglaIdByDependencia($id){
        
        $dependencia = ApelacionDependencia::find($id);

        return $dependencia->sigla;
    }

    public function getNextNroDoc($dependencia_id,$tipo_documento_id){

        $value = ApelacionCorrelativo::where([
            ['periodo',date('Y')],
            ['dependencia_id',$dependencia_id],
            ['tipo_documento_id',$tipo_documento_id]            
        ])->max('numero_doc');

        if ($value != null) {
            $value = (int) $value;
            $value++;            
            return $this->getFormaNroDoc($value);
        }
        return $this->getFormaNroDoc(1);
    }

    public function getFormaNroDoc($value){  
        
        if($value){
            $value = '0000000000' . $value;
            $value = substr($value, -$this->longitudNroDoc, $this->longitudNroDoc);
        }          
        return $value;
    }
}