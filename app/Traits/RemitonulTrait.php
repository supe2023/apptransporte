<?php
namespace App\Traits;

use App\ApelacionDependencia;
use App\NulidadRemito;

trait RemitonulTrait {

    public $longitudNroDoc = 5;

    public function getMaxNumeroEmision(){

        $value = NulidadRemito::max('numero_emision');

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
        
        $dependencia = ApelacionDependencia::find($id);

        return $dependencia->empleado_id;
    }

    public function getSiglaIdByDependencia($id){
        
        $dependencia = ApelacionDependencia::find($id);

        return $dependencia->sigla;
    }

    public function getNextNroDoc($dependencia_id,$tipo_documento_id){

        $value = NulidadRemito::where([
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
        
        /* if($value){
            $value = '0000000000' . $value;
            $value = substr($value, -$this->longitudNroDoc, $this->longitudNroDoc);
        }  */         
        return $value;
    }

    function url_exists( $url = NULL ) {

        if( empty( $url ) ){
            return false;
        }
    
        $ch = \curl_init( $url );
     
        // Establecer un tiempo de espera
        \curl_setopt( $ch, CURLOPT_TIMEOUT, 5 );
        \curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, 5 );
    
        // Establecer NOBODY en true para hacer una solicitud tipo HEAD
        \curl_setopt( $ch, CURLOPT_NOBODY, true );
        // Permitir seguir redireccionamientos
        \curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
        // Recibir la respuesta como string, no output
        \curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    
        // Descomentar si tu servidor requiere un user-agent, referrer u otra configuración específica
        // $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36';
        // curl_setopt($ch, CURLOPT_USERAGENT, $agent)
    
        $data = \curl_exec( $ch );
    
        // Obtener el código de respuesta
        $httpcode = \curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        //cerrar conexión
        \curl_close( $ch );
    
        // Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
        $accepted_response = array( 200, 301, 302 );
        if( in_array( $httpcode, $accepted_response ) ) {
            return true;
        } else {
            return false;
        }
    
    }
}