<?php
namespace App\Traits;
use Carbon\Carbon;


trait FechaTrait {

    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");

    public function getFechaDayMonthTextYear($fecha){

        if($fecha){
            $fecha = Carbon::parse($fecha);

            $mes = ucfirst($this->meses[($fecha->format('n')) - 1]);        
    
            $periodo = Carbon::parse($fecha)->format('Y');
    
            $dia = Carbon::parse($fecha)->format('d');
            $resultado = $dia.' de '.$mes.' del '.$periodo;
        }else{
            $resultado = '';
        }

        //$resultado = $fecha;
        return $resultado;
    }

    public function getFechaDayTextMonthTextYearText($fecha){

        $fecha = Carbon::parse($fecha);
        $mes = ucfirst($this->meses[($fecha->format('n')) - 1]);
        $formatterES = new \NumberFormatter("es", \NumberFormatter::SPELLOUT);
        $periodo = $formatterES->format(Carbon::parse($fecha)->format('Y'));
        $dia = $formatterES->format(Carbon::parse($fecha)->format('d'));
        return $dia.' de '.$mes.' del '.$periodo;
    }

    public function getFormatFecha($fecha){

        if($fecha){
            $fecha = Carbon::parse($fecha);
            $mes = Carbon::parse($fecha)->format('m');     
            $periodo = Carbon::parse($fecha)->format('Y');
            $dia = Carbon::parse($fecha)->format('d');
            $resultado = $dia.'/'.$mes.'/'.$periodo;
        }else{
            $resultado = '';
        }

        //$resultado = $fecha;
        return $resultado;
    }
}