<?php
namespace App\Traits;

use App\TramiteDependencia;
use App\TramiteRemito;

trait TramiteRemitoTrait {

    public $longitudNroDoc = 5;

    public function getMaxNumeroEmision(){

        $value = TramiteRemito::max('numero_emision');

        if ($value != null) {
            $value = (int) $value;
            $value++;
            $maxCodigo = '0000000000' . $value;
            $maxCodigo = substr($maxCodigo, -10, 10);
            return $maxCodigo;
        }
        return '0000000001';
    }

    public function getEmpleadoIdByDependencia($id){
        
        $dependencia = TramiteDependencia::find($id);

        return $dependencia->empleado_id;
    }

    public function getSiglaIdByDependencia($id){
        
        $dependencia = TramiteDependencia::find($id);

        return $dependencia->sigla;
    }

    public function getNextNroDoc($dependencia_id,$tipo_documento_id){

        $value = TramiteRemito::where([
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
        return (int)$value;
    }

    public function getMaxNumeroSecuencia(){

        $value = TramiteRemito::max('numero_secuencia');

        if ($value != null) {
            $value = (int) $value;
            $value++;
            $maxCodigo = '0000000000' . $value;
            $maxCodigo = substr($maxCodigo, -10, 10);
            return $maxCodigo;
        }
        return '0000000001';
    }
}