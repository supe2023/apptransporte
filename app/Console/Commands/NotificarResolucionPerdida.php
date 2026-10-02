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
use App\Traits\FraccionamientoTrait;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use PDF;
use DB;


class NotificarResolucionPerdida extends Command
{

    use FraccionamientoTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notificar:resolucion-perdida';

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
       ->orderBy('id','ASC')       
       ->get();       

       \Log::channel('resoluciones')->debug('inicio verificando fraccionamientos aprobados');
    

       foreach($fraccionamientos as $fraccionamiento){

            $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);                                                   

            $sistema_fraccionamiento_cuotas = $sistema_fraccionamiento->sistema_fraccionamiento_cuota()->where('EST_PROCESO','001')->get();
                    
            $fecha_actual = Carbon::now()->format('Y-m-d');            

            if (config('app.env') == 'prod'){
                $email = $fraccionamiento->correo;
                if($fraccionamiento->nro_expediente){ //coactivo
                    $emails = ['llggmze@hotmail.com'];
                }else{
                    //$emails = ['GECT@MUNICALLAO.GOB.PE'];
                }                
            }
    
            if (config('app.env') == 'local'){
                $email = $fraccionamiento->correo;
                $emails = ['yavidamian@gmail.com','helmutpardo@gmail.com'];
            }

            foreach($sistema_fraccionamiento_cuotas as $key => $cuota){
                
                if($fecha_actual>$cuota->FEC_VENCIMIENTO){
                    
                    $dias_vencidos = Carbon::parse($cuota->FEC_VENCIMIENTO)->diffInDays(Carbon::parse($fecha_actual));

                    if($dias_vencidos==1){
                        \Log::channel('resoluciones')->debug('cuota por vencer '.$cuota->ID_FRACCIONAMIENTO_CUOTA);
                        Mail::to($email)   
                        ->bcc($emails,config('app.name').' - RECORDATORIO DE PAGO DE CUOTA '.$cuota->CODIGO_CUOTA)     
                        ->queue(new NotificarCuotaPorVencer($cuota,$fraccionamiento)); 
                    }

                    if($dias_vencidos>2){

                        if(!$fraccionamiento->nro_expediente){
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
                           
                            // $sistema_papeleta = SistemaPapeleta::find($fraccionamiento->id_papeleta);
                            // $sistema_papeleta->EST_MOVIMIENTO = '020';
                            // $sistema_papeleta->save();
    
                            \Log::channel('resoluciones')->debug('Resolucion perdida '.$resolucion_perdida->id);
    
                            // SistemaFraccionamientoCuota::where('ID_FRACCIONAMIENTO',$cuota->ID_FRACCIONAMIENTO)
                            // ->where('EST_PROCESO','001')
                            // ->update(['INT_ELIMINAR' => 1]);
                                                     
                            \Log::channel('resoluciones')->debug('Resolucion perdida desactivo '.$resolucion_perdida->id);
                            
                            //descargar resolución perdida
                            $this->guardarResolucionPerdida($resolucion_perdida->id);   
                            
                            Mail::to($email)
                            ->bcc($emails,config('app.name').' - RESOLUCIÓN DE PERDIDA DE FRACCIONAMIENTO '.$resolucion_perdida->nro_resolucion)      
                            ->queue(new EnviarResolucionPerdida($resolucion_perdida));                                       
                            
                            //ANULA CUOTAS
                            DB::connection('sqlsrv_saitt')->statement("UPDATE SISTEMA.FRACCIONAMIENTO_CUOTA 
                                SET 
                                    EST_PROCESO = '002',
                                    EST_MOVIMIENTO = '003',
                                    FEC_MODIFICA = GETDATE(),
                                    ID_MODIFICA = 1
                                WHERE
                                ID_FRACCIONAMIENTO = '$resolucion_perdida->id_fraccionamiento' AND
                                EST_PROCESO = '001'
                            ");
                            //ANULA FRACCIONAMIENTO
                            DB::connection('sqlsrv_saitt')->statement("UPDATE fr
                                SET
                                    fr.ANU_NRO_RESOLUCION =  (SELECT  per.nro_resolucion FROM [SERVCTC-DBSQL].[ControlpkModulo].[dbo].[resolucion_perdida] per where per.ID_FRACCIONAMIENTO = fr.ID_FRACCIONAMIENTO),
                                    fr.ANU_NRO_VALOR = (SELECT  per.nro_valor FROM [SERVCTC-DBSQL].[ControlpkModulo].[dbo].[resolucion_perdida] per where per.ID_FRACCIONAMIENTO = fr.ID_FRACCIONAMIENTO),
                                    fr.ANU_FEC_RESOLUCION = (SELECT  per.fec_resolucion FROM [SERVCTC-DBSQL].[ControlpkModulo].[dbo].[resolucion_perdida] per where per.ID_FRACCIONAMIENTO = fr.ID_FRACCIONAMIENTO),
                                    fr.ANU_RUTA_ARCHIVO = '',
                                    fr.EST_PROCESO = '002',
                                    fr.EST_MOVIMIENTO = '003',
                                    fr.FEC_MODIFICA = GETDATE(),
                                    fr.ID_MODIFICA = 1
                                    from SISTEMA.FRACCIONAMIENTO fr  
                                WHERE
                                fr.ID_FRACCIONAMIENTO = '$resolucion_perdida->id_fraccionamiento'
                            ");
                            //ACTUALIZA ESTADO DE PAPELETA
                            DB::connection('sqlsrv_saitt')->statement("UPDATE SISTEMA.PAPELETA SET EST_MOVIMIENTO='052' WHERE ID_PAPELETA = '$resolucion_perdida->id_papeleta'");


                            // $resultSp = DB::connection('sqlsrv_saitt')->statement('SET NOCOUNT ON ;EXEC [dbo].[sp_generar_perdida_fraccionamiento] ?',array($fraccionamiento->id_papeleta));
                        }                
                    }
                }else{

                    $dias_por_vencer = Carbon::parse($cuota->FEC_VENCIMIENTO)->diffInDays(Carbon::parse($fecha_actual));                    

                    if($dias_por_vencer<=2){                        
                        \Log::channel('resoluciones')->debug('cuota por vencer '.$cuota->ID_FRACCIONAMIENTO_CUOTA);
                        Mail::to($email)        
                        ->bcc($emails,config('app.name').' - RECORDATORIO DE PAGO DE CUOTA '.$cuota->CODIGO_CUOTA) 
                        ->queue(new NotificarCuotaPorVencer($cuota,$fraccionamiento));                        
                    }       
                }
            }

            $this->desactivarFraccionamientoNuevosVencidos();

       }

       \Log::channel('resoluciones')->debug('fin verificando fraccionamientos aprobados');

    }

    public function desactivarFraccionamientoNuevosVencidos(){

        $fraccionamientos = Fraccionamiento::isActive()
       ->whereNull('id_reclamo')
       ->whereIn('estado_id',[Detalle::ID_FRACCIONAMIENTO_REGISTRADO,Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR])
       ->orderBy('id','ASC')       
       ->get();     

       foreach($fraccionamientos as $fraccionamiento){

            $fecha_actual = Carbon::now()->format('Y-m-d');

            $dias_vencidos = Carbon::parse($fraccionamiento->fecha)->diffInDays(Carbon::parse($fecha_actual));

            if($dias_vencidos>25){
                $fraccionamiento->int_eliminar = 0;
                $fraccionamiento->save();
            }

       }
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
}
