<?php

namespace App\Console\Commands;

use App\Detalle;
use App\Fraccionamiento;
use App\Mail\fraccionamiento\EnviarResolucionPerdida;
use App\Mail\fraccionamiento\NotificarCuotaPorVencer;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\Models\SERVCTCCALLAO4\SistemaResolucion;
use App\ResolucionPerdida;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use PDF;

class NotificarResolucionPerdidaRegularizar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notificar:resolucion-perdida-regularizar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notifica perdida de resolucion';

    /**
     * Create a new command instance.
     *
     * @return void
     */

    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre"); 
    
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {   
       $fraccionamientos = Fraccionamiento::isActive()
       ->whereNotNull('id_reclamo')
       ->where('estado_id',Detalle::ID_FRACCIONAMIENTO_APROBADO)
    //    ->whereIn('id',[1014])
       ->whereIn('id',[1013,1088,1072,1071,1151,1150,908])
       ->orderBy('id','ASC')       
       ->get();

       \Log::channel('resoluciones')->debug('inicio verificando fraccionamientos aprobados regularizar');
        
    //    dd($fraccionamientos);
    //    dd($fraccionamientos);

       foreach($fraccionamientos as $fraccionamiento){

            $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);                                                   

            $cuota = $sistema_fraccionamiento->sistema_fraccionamiento_cuota()->where('EST_PROCESO','001')->first();
                    
            $fecha_actual = Carbon::now()->format('Y-m-d');            

            if (config('app.env') == 'prod'){
                $email = $fraccionamiento->correo;
                $emails = ['yavidamian@gmail.com','helmutpardo@gmail.com'];
            }
    
            if (config('app.env') == 'local'){
                $email = $fraccionamiento->correo;
                $emails = ['yavidamian@gmail.com','helmutpardo@gmail.com'];
            }

            \Log::channel('resoluciones')->debug('Resolucion perdida fraccionamiento '.$cuota->ID_FRACCIONAMIENTO);

            $resolucion_perdida = new ResolucionPerdida();
            $resolucion_perdida->nro_resolucion = $this->getNextNroResolucion();
            $resolucion_perdida->nro_valor = $this->getNextNroValor();
            $resolucion_perdida->fec_resolucion = Carbon::now()->format('Y-d-m H:i');
            $resolucion_perdida->id_reclamo = $fraccionamiento->id_reclamo;
            $resolucion_perdida->id_fraccionamiento = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
            $resolucion_perdida->id_papeleta = $fraccionamiento->id_papeleta;
            $resolucion_perdida->int_eliminar = 1;
            $resolucion_perdida->fecha_registro = Carbon::now()->format('Y-d-m H:i');
            $resolucion_perdida->nro_expediente = $fraccionamiento->nro_expediente;
            $resolucion_perdida->id_fraccionamiento_cuota = $cuota->ID_FRACCIONAMIENTO_CUOTA;
            $resolucion_perdida->save();

            $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_PERDIDA;
            $fraccionamiento->id_resolucion_perdida = $resolucion_perdida->id;
            $fraccionamiento->save();

            \Log::channel('resoluciones')->debug('Resolucion perdida '.$resolucion_perdida->id);

            SistemaFraccionamientoCuota::where('ID_FRACCIONAMIENTO',$cuota->ID_FRACCIONAMIENTO)
            ->where('EST_PROCESO','001')
            ->update(['INT_ELIMINAR' => 1]);
                                        
            \Log::channel('resoluciones')->debug('Resolucion perdida desactivo '.$resolucion_perdida->id);

            Mail::to($email)
            ->bcc($emails,config('app.name').' - RESOLUCIÓN DE PERDIDA DE FRACCIONAMIENTO '.$resolucion_perdida->nro_resolucion)      
            ->queue(new EnviarResolucionPerdida($resolucion_perdida)); 

            //descargar resolución perdida
            $this->descargarResolucionPerdida($resolucion_perdida->id);
       }

       \Log::channel('resoluciones')->debug('fin verificando fraccionamientos aprobados regularizar');

    }

    public function getNextNroValor()
    {
        $resolucion_perdida = ResolucionPerdida::max('nro_valor');

        if($resolucion_perdida){
            return $resolucion_perdida+1;
        }

        return 1;
    }

    public function getNextNroResolucion()
    {
        $value = $this->getNextNroValor();
        $value = (int) $value;        
        $maxCodigo = '000000' . $value;
        $maxCodigo = substr($maxCodigo, -6, 6);
        return $maxCodigo.'-'.date('Y');    
    }

    public function descargarResolucionPerdida($id)
    {
        $dirTmp =  public_path().'/file/resoluciones';
        $id = $id;
        $fraccionamiento = Fraccionamiento::where('id_resolucion_perdida',$id)->first();    
        $resolucion_perdida = ResolucionPerdida::find($fraccionamiento->id_resolucion_perdida);              
        $sistema_reclamo = SistemaReclamo::find($resolucion_perdida->id_reclamo);     
        $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);   
        $sistema_fraccionamiento_cuota = SistemaFraccionamientoCuota::find($resolucion_perdida->id_fraccionamiento_cuota);
        $sistema_papeleta = SistemaPapeleta::find($resolucion_perdida->id_papeleta);        

        $fecha = Carbon::parse($resolucion_perdida->fec_resolucion);
        $mes = strtolower($this->meses[($fecha->format('n')) - 1]);        

        if(count($sistema_fraccionamiento->sistema_fraccionamiento_cuota)>0){
            
            $fecha = Carbon::parse($sistema_reclamo->sistema_reclamo_papeleta->FEC_DOC_RESPUESTA);           
            $mes = strtolower($this->meses[($fecha->format('n')) - 1]);
        
            if($fraccionamiento->nro_expediente){

                $nombre_pdf = 'PCO-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;

                $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-coactivo-perdida',[
                    'resolucion_perdida'=>$resolucion_perdida,                
                    'sistema_reclamo'=>$sistema_reclamo,  
                    'sistema_fraccionamiento_cuota'=>$sistema_fraccionamiento_cuota,
                    'sistema_papeleta'=>$sistema_papeleta,
                    'mes'=>$mes
                ])
                ->save($dirTmp.'/'.$nombre_pdf.'.pdf');

            }else{

                $nombre_pdf = 'PO-'.substr($sistema_reclamo->NRO_DOC_RECLAMO,0,4).'-'.$id;

                $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-perdida',[
                    'resolucion_perdida'=>$resolucion_perdida,                
                    'sistema_reclamo'=>$sistema_reclamo,  
                    'sistema_fraccionamiento_cuota'=>$sistema_fraccionamiento_cuota,
                    'sistema_papeleta'=>$sistema_papeleta,
                    'mes'=>$mes
                ])
                ->save($dirTmp.'/'.$nombre_pdf.'.pdf');
            }
        }
    }
}
