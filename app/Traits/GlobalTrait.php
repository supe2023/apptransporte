<?php
namespace App\Traits;
use Carbon\Carbon;
use App\ApelacionPeriodo;


trait GlobalTrait {

    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");

    public function getAniobyFecha($fecha){

        if($fecha){
            $fecha = Carbon::parse($fecha);
            $periodo = Carbon::parse($fecha)->format('Y');
        }else{
            $periodo = '';
        }
        return $periodo;

    }

    public function getFormatDateBD($fecha){

        if($fecha){
            $fecha = Carbon::parse($fecha);
            $periodo = Carbon::parse($fecha)->format('Y-m-d');
        }else{
            $periodo = '';
        }
        return $periodo;

    }

    public function getSiglasByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                $siglas = '-MPC-GGTU/GTT';
            }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-16' ) {
                $siglas = '-MPC-GTMU/SGFTT';
            }else{
                $siglas = '-MPC-ODSSTTMU-GG-GFT-SGPS';
            }
        }else{
            $siglas = '';
        }
        return $siglas;

    }

    public function getSiglasByFechaGerencia($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                $siglas = '-MPC/GGTU';
            }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-16' ) {
                $siglas = '-MPC/GTMU';
            }else{
                $siglas = '-MPC-ODSSTTMU-GG-GFT';
            }
        }else{
            $siglas = '';
        }
        return $siglas;

    }

    public function getNombreGerenciaByFecha($fecha,$tipo){

        $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
        if($fecha){
            if($tipo == 0){
                if($fecha_parseada < '2023-02-06'){
                    $nombre = 'Gerencia General de Transporte Urbano';
                }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-16' ) {
                    $nombre = 'Gerencia de Transporte y Movilidad Urbana';
                }else{
                    $nombre = 'Gerencia de Fiscalización y Transporte';
                }

            }else{
                if($fecha_parseada < '2023-02-06'){
                    $nombre = 'GERENCIA GENERAL DE TRANSPORTE URBANO';
                }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-03' ) {
                    $nombre = 'GERENCIA DE TRANSPORTE Y MOVILIDAD URBANA';
                }else{
                    $nombre = 'GERENCIA DE FISCALIZACIÓN Y TRANSPORTE';
                }
            }
        }else {
            $nombre = '';
        }


        return $nombre;
    }

    public function getNombreSubGerenciaByFecha($fecha,$tipo){

        $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
        if($fecha){
            if($tipo == 0){
                if($fecha_parseada < '2023-02-06'){
                    $nombre = 'Gerencia de Transporte y Tránsito';
                }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-16' ) {
                    $nombre = 'Sub Gerencia de Fiscalización de Transporte y Tránsito';
                }else{
                    $nombre = 'Sub Gerencia de Procedimiento Sancionador';
                }

            }else{
                if($fecha_parseada < '2023-02-06'){
                    $nombre = 'GERENCIA DE TRANSPORTE Y TRÁNSITO';
                }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada <= '2023-07-03' ) {
                    $nombre = 'SUBGERENCIA DE FISCALIZACIÓN DE TRANSPORTE Y TRÁNSITO';
                }else{
                    $nombre = 'SUBGERENCIA DE PROCEDIMIENTO SANCIONADOR';
                }
            }
        }else {
            $nombre = '';
        }


        return $nombre;
    }

    public function getCargoGerenciaByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                $nombre = 'GERENTE GENERAL DE TRANSPORTE URBANO';
            }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada < '2023-07-16' ) {
                $nombre = 'GERENTE DE TRANSPORTE Y MOVILIDAD URBANA';
            }else{
                $nombre = 'GERENTE DE FISCALIZACIÓN Y TRANSPORTE';
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }


    public function getDecretoAlcaldiaByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-07-17'){
                $nombre = '01-2019 DA/MPC';
            } elseif ($fecha_parseada >= '2023-07-17'  && $fecha_parseada < '2025-12-15' ) {
                $nombre = '017-2023-ALC/MPC';
            }elseif ($fecha_parseada >= '2025-12-15'  && $fecha_parseada < '2026-02-04' ) {
                $nombre = '008-2025-ALC/MPC';
            } else{
                $nombre = '002-2026-ALC/MPC';
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }


    public function getOrdenanzaMunicipalByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada >= '2025-12-15'){
                $nombre = '030-2025/MPC';
            } elseif ($fecha_parseada >= '2023-12-29'  && $fecha_parseada <= '2025-12-14' ) {
                $nombre = '033-2023/MPC';
            } elseif ($fecha_parseada >= '2023-02-06') {
                $nombre = '004-2023/MPC';
            } else {
                $nombre = '017-2018/MPC';
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }

    public function getCargoSubGerenciaByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                $nombre = 'GERENTE DE TRANSPORTE Y TRÁNSITO';
            }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada < '2023-07-16' ) {
                $nombre = 'SUB GERENTE DE FISCALIZACIÓN DE TRÁNSITO Y TRANSPORTE';
            }else{
                $nombre = 'SUB GERENTE DE PROCEDIMIENTO SANCIONADOR';
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }

    public function getCoactivoByFecha($fecha){

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                $nombre = 'Gerencia de Ejecutoría Coactiva';
            }elseif ($fecha_parseada >= '2023-02-06'  && $fecha_parseada < '2023-07-16' ) {
                $nombre = 'SubGerencia de Recaudación';
            }else{
                $nombre = 'Oficina de Ejecutoría Coactiva';
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }


    public function getNombreResolucion($fecha,$codinfraccion){

        $codigo = trim($codinfraccion);

        if($fecha){
            $fecha_parseada = Carbon::parse($fecha)->format('Y-m-d');
            if($fecha_parseada < '2023-02-06'){
                if($codigo == 'M1' || $codigo == 'M2' || $codigo == 'M3' || $codigo == 'M4' || $codigo == 'M5' || $codigo == 'M27'){
                    $nombre = 'Resolución Gerencial';
                }else{
                    $nombre = 'Resolución Gerencial de Sanción';
                }
            }else{
                if($codigo == 'M1' || $codigo == 'M2' || $codigo == 'M3' || $codigo == 'M4' || $codigo == 'M5' || $codigo == 'M27'){
                    $nombre = 'Resolución Subgerencial';
                }else{
                    $nombre = 'Resolución Subgerencial de Sanción';
                }
            }
        }else{
            $nombre = '';
        }
        return $nombre;
    }

    public function numeroALetras($numero){
        // Arreglos de unidades y centenas
        $unidad = array(
            0 => 'cero', 1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco',
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve', 10 => 'diez', 11 => 'once',
            12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince', 16 => 'dieciséis',
            17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve', 20 => 'veinte',
            30 => 'treinta', 40 => 'cuarenta', 50 => 'cincuenta', 60 => 'sesenta', 70 => 'setenta',
            80 => 'ochenta', 90 => 'noventa', 100 => 'cien'
        );

        $centenas = array(100 => 'ciento', 200 => 'doscientos', 300 => 'trescientos', 400 => 'cuatrocientos',
            500 => 'quinientos', 600 => 'seiscientos', 700 => 'setecientos', 800 => 'ochocientos', 900 => 'novecientos');

        // Separar la parte entera y decimal
        $entero = floor($numero); // Parte entera
        $decimal = round(($numero - $entero) * 100); // Parte decimal, se multiplica por 100 para obtener los centavos

        // Convertir la parte entera a letras
        $parteEntera = $this->convertirParteEntera($entero, $unidad, $centenas);

        // Asegurar que la parte decimal tenga siempre 2 dígitos
        $parteDecimal = str_pad($decimal, 2, '0', STR_PAD_LEFT);

        // Retornar el formato "Parte entera con XX/100 soles"
        return ucfirst($parteEntera) . ' con ' . $parteDecimal . '/100 soles';
    }

    private function convertirParteEntera($numero, $unidad, $centenas){
        // Casos simples para unidades y decenas
        if ($numero < 20) {
            return $unidad[$numero]; // acceso correcto a las unidades
        } elseif ($numero < 100) {
            $decenas = floor($numero / 10) * 10;
            $unidadRestante = $numero % 10;
            return $unidad[$decenas] . ($unidadRestante > 0 ? ' y ' . $unidad[$unidadRestante] : ''); // acceso correcto a unidades
        } elseif ($numero < 1000) {
            $centena = floor($numero / 100) * 100;
            $resto = $numero % 100;
            if ($centena == 100 && $resto == 0) {
                return $unidad[100]; // "Cien" exacto
            } else {
                return $centenas[$centena] . ' ' . $this->convertirParteEntera($resto, $unidad, $centenas);
            }
        } elseif ($numero < 1000000) {
            $mil = floor($numero / 1000);
            $resto = $numero % 1000;
            return $this->convertirParteEntera($mil, $unidad, $centenas) . ' mil' . ($resto > 0 ? ' ' . $this->convertirParteEntera($resto, $unidad, $centenas) : '');
        } elseif ($numero < 1000000000) {
            $millones = floor($numero / 1000000);
            $resto = $numero % 1000000;
            return $this->convertirParteEntera($millones, $unidad, $centenas) . ' millones' . ($resto > 0 ? ' ' . $this->convertirParteEntera($resto, $unidad, $centenas) : '');
        }

        return "Número demasiado grande para convertir";
    }

    public function getNameYear($fecha){
        $periodo = Carbon::parse($fecha)->format('Y');
        $anio = ApelacionPeriodo::where('periodo',$periodo)->get();
        return $anio[0]->descripcion;
    }

}
