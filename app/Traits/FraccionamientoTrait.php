<?php
namespace App\Traits;

use App\Fraccionamiento;
use App\FraccionamientoCategoria;
use App\Models\SERVCTCCALLAO4\PapeletaFraccionamientoView;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\ResolucionPerdida;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PDF;
use DB;
trait FraccionamientoTrait {

    private function getMaxNumeroCuotas($monto)
    {
        $numeroCuotas = 0;        

        $fraccionamientoCategoria = FraccionamientoCategoria::isActive()->get();

        foreach($fraccionamientoCategoria as $value){
    
            $numeroCuotasTmp = $value->cant_cuotas;
            if($monto>=$value->uit_monto){
                $numeroCuotas = $numeroCuotasTmp;
            }                        
        }

        return $numeroCuotas;
    }    

    public function calcularFraccionamiento($id,$nro_cuota){
/*
        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$id)->first();

        $valor = 12;

        $tamn_anual = $valor/100;

        $monto_total = $papeleta->MONTO_INSOLUTO;

        $tasa_fraccionamiento = pow((1+$tamn_anual),(1/12))-1;

        $numeroCuotas = $nro_cuota;

        $factor_cuota = (pow((1+$tasa_fraccionamiento),$numeroCuotas)*$tasa_fraccionamiento)/(pow((1+$tasa_fraccionamiento),$numeroCuotas)-1);
        
        $monto_fraccionado =  round($monto_total*$factor_cuota);      

        $fecha = Carbon::now();

        $mon_ga = 0;
        $mon_ge = 0;
        $mon_factor = 0;
        $mon_costas = 0;

        if($papeleta->NRO_EXPEDIENTE){
            $mon_ga = round($papeleta->MONTO_GA/$numeroCuotas,2); 
            $mon_ge = round($papeleta->MONTO_GE/$numeroCuotas,2);
            $mon_factor = round($papeleta->MONTO_FACTOR/$numeroCuotas,2);
            $mon_costas = round($papeleta->MONTO_COSTAS/$numeroCuotas,2);
            $tamn_anual = 0;            
        }

        $data = [];

        for($i = 0; $i<$numeroCuotas;$i++){
            
            $amortizacion = 0;
            $interes = 0;                          

            if($i==0){
                $fecha_vencimiento = $fecha->addDays(30);               
                $interes =  $monto_total*(($tasa_fraccionamiento/30)*30); //round
                $fecha_vencimiento_formateada = $fecha_vencimiento->format('d-m-Y');
                $amortizacion =  $monto_fraccionado - $interes; //round
                $saldo = $monto_total-$amortizacion; //round
            }else{
                $proxima_fecha = $data[$i-1]['fec_vencimiento'];                
                $fecha_vencimiento = Carbon::parse($proxima_fecha)->addDays(30);   
                $saldo = $data[$i-1]['saldo'];       
                $dias = Carbon::parse($fecha_vencimiento)->diffInDays(Carbon::parse($proxima_fecha));
                $interes =  $saldo*(($tasa_fraccionamiento/30)*$dias); //round
                $fecha_vencimiento_formateada = $fecha_vencimiento->format('d-m-Y');                
                $amortizacion =  ($i+1==$numeroCuotas)?$saldo:$monto_fraccionado - $interes; //round
                $saldo = $saldo-$amortizacion; //round
            }

            $mon_total = $monto_fraccionado+$mon_factor+$mon_ga+$mon_ge+$mon_costas;

            $value = [
                'amortizacion'=>$amortizacion,
                'saldo'=>$saldo,
                // 'mon_insoluto'=>$monto_fraccionado,
                'mon_insoluto'=>$mon_total-$interes,
                'fec_vencimiento'=>$fecha_vencimiento_formateada,        
                'mon_interes'=>$interes,                      
                'mon_ga'=>$mon_ga,
                'mon_factor'=>$mon_factor,
                'mon_ge'=>$mon_ge,
                'tamn'=>$tamn_anual,
                'mon_total'=>$mon_total,
                'mon_costas'=>$mon_costas
            ];

            array_push($data,$value);
        }

        return $data;
        */

//laura 13/10/2023
        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$id)->first();
        $id_papeleta=$papeleta->ID_PAPELETA;
         
         $resultado = DB::connection('sqlsrv_saitt')->select(
                    "exec [SISTEMA].[SP_FRACCIONAMIENTO_CUOTA_PREVIO] '$id_papeleta','$nro_cuota'" );
        
        
        
        
            $data = [];
            
        
            foreach($resultado as $item)
            {
                array_push($data,(array)$item);
        
            }

        
           return   $data;


    }

    public function guardarResolucion($id){

        $dirTmp = Storage::disk('fraccionamiento-resolucion')->getDriver()->getAdapter()->getPathPrefix();        

        $pdf = $this->getPdfResolucion($id);

        if($pdf){
            $nombre_pdf = $nombre_pdf = $this->getNombreFileResolucion($id);    
            $pdf->save($dirTmp.'/'.$nombre_pdf.'.pdf');  
        }           

        \Log::channel('resoluciones')->debug('guardando resolución '.$nombre_pdf);

    }

    public function getPdfResolucion($id){

        $fraccionamiento = Fraccionamiento::find($id);        
        $sistema_reclamo = SistemaReclamo::find($fraccionamiento->id_reclamo);
        $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);

        $pdf = null;

        if(count($sistema_fraccionamiento->sistema_fraccionamiento_cuota)>0){                                 
        
            if($fraccionamiento->nro_expediente){                               

                $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-coactivo-aprobado',[   
                    'fraccionamiento'=>$fraccionamiento,                                  
                    'sistema_reclamo'=>$sistema_reclamo, 
                    'sistema_fraccionamiento'=>$sistema_fraccionamiento,                              
                ]);                                              

            }else{                
                
                $fechaLimite = '20240523'; // Fecha límite en formato AAAAMMDD
                $fecha=$sistema_reclamo->sistema_reclamo_papeleta->FEC_DOC_RESPUESTA;
                $fechaFormateada = str_replace("-", "", $fecha);
                
// return (intval($fechaFormateada) >=intval ($fechaLimite));
            // $verificar='';
                if (intval($fechaFormateada) >=intval($fechaLimite)) {
                    // $verificar='ok';
                    $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-aprobado_mayor20052024',[  
                        'fraccionamiento'=>$fraccionamiento,                                            
                        'sistema_reclamo'=>$sistema_reclamo, 
                        'sistema_fraccionamiento'=>$sistema_fraccionamiento,                    
                    ]);  
                } else {
                    // $verificar='atras';

                    $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-aprobado',[  
                        'fraccionamiento'=>$fraccionamiento,                                            
                        'sistema_reclamo'=>$sistema_reclamo, 
                        'sistema_fraccionamiento'=>$sistema_fraccionamiento,                    
                    ]);  
                }
                
                // return $verificar;                       
            }
            
        }

        return $pdf;
    }

    public function getNombreFileResolucion($id){

        $fraccionamiento = Fraccionamiento::find($id);   

        $sistema_reclamo = SistemaReclamo::find($fraccionamiento->id_reclamo);

        if($fraccionamiento->nro_expediente){          

            $nombre_pdf = 'CO-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;                                           

        }else{

            $nombre_pdf = 'OR-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;                            
        }

        return $nombre_pdf;
    }

    public function guardarResolucionPerdida($id){
        
        $dirTmp = Storage::disk('fraccionamiento-resolucion')->getDriver()->getAdapter()->getPathPrefix();
        
        $pdf = $this->getPdfResolucionPerdida($id);

        if($pdf){
            $nombre_pdf = $this->getNombreFileResolucionPerdida($id);
            $pdf->save($dirTmp.'/'.$nombre_pdf.'.pdf');
        }

        \Log::channel('resoluciones')->debug('guardando resolución perdida '.$nombre_pdf);

    }

    public function getPdfResolucionPerdida($id){

        $fraccionamiento = Fraccionamiento::find($id);        
        $fraccionamiento = Fraccionamiento::where('id_resolucion_perdida',$id)->first();    
        $resolucion_perdida = ResolucionPerdida::find($fraccionamiento->id_resolucion_perdida);              
        $sistema_reclamo = SistemaReclamo::find($resolucion_perdida->id_reclamo);     
        $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);   
        $sistema_fraccionamiento_cuota = SistemaFraccionamientoCuota::find($resolucion_perdida->id_fraccionamiento_cuota);
        $sistema_papeleta = SistemaPapeleta::find($resolucion_perdida->id_papeleta);
        $pdf = null;

        if(count($sistema_fraccionamiento->sistema_fraccionamiento_cuota)>0){                                 
        
            if($fraccionamiento->nro_expediente){                               

                $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-coactivo-perdida',[
                    'resolucion_perdida'=>$resolucion_perdida,                
                    'sistema_reclamo'=>$sistema_reclamo,  
                    'sistema_fraccionamiento_cuota'=>$sistema_fraccionamiento_cuota,
                    'sistema_papeleta'=>$sistema_papeleta                    
                ]);                                              

            }else{        

                $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-perdida',[
                    'resolucion_perdida'=>$resolucion_perdida,                
                    'sistema_reclamo'=>$sistema_reclamo,  
                    'sistema_fraccionamiento_cuota'=>$sistema_fraccionamiento_cuota,
                    'sistema_papeleta'=>$sistema_papeleta,                    
                ]);                              
            }            
        }

        return $pdf;
    }

    public function getNombreFileResolucionPerdida($id){

        $fraccionamiento = Fraccionamiento::find($id);   

        $sistema_reclamo = SistemaReclamo::find($fraccionamiento->id_reclamo);

        if($fraccionamiento->nro_expediente){          

            $nombre_pdf = 'PCO-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;                                           

        }else{

            $nombre_pdf = 'PO-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;                            
        }

        return $nombre_pdf;
    }

    public function guardarSolicitud($id){
        
        $dirFraccionamiento = Storage::disk('fraccionamiento')->getDriver()->getAdapter()->getPathPrefix();        
        
        $fraccionamiento = Fraccionamiento::find($id);     

        $dirTmp = Storage::disk('fraccionamiento-solicitud')->getDriver()->getAdapter()->getPathPrefix(); 

        $temp = Storage::disk('temp')->getDriver()->getAdapter()->getPathPrefix();

        $pdf = \PDFMerger::init();     

        foreach($fraccionamiento->fraccionamiento_file as $value){

            $ruta = $dirFraccionamiento.'/'.$fraccionamiento->id.'/'.$value->nombre;

            if($value->extension!='pdf'){
                $pdftemp = PDF::loadView('reporte.fraccionamiento.view',[                       
                    'ruta'=>$ruta                              
                ]);
                // ->save($temp.'/'.$value->id.'.PDF'); 

                Storage::put('public/temp/'.$value->id.'.pdf', $pdftemp->output());

                $rutaTmp =  $temp.'/'.$value->id.'.pdf';   
               
                $pdf->addPathToPDF($rutaTmp,'all','P');

            }else{
                // dd($ruta);              
                $pdf->addPathToPDF($ruta,'all','P');
            }              
             
        }

        $nombre_pdf = $fraccionamiento->id.'-SOLICITUD.pdf';

        $pdf->merge();           
        $pdf->save($dirTmp.'/'.$nombre_pdf);
    }

}