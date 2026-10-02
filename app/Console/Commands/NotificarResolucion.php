<?php

namespace App\Console\Commands;

use App\Detalle;
use App\Fraccionamiento;
use App\Mail\fraccionamiento\EnviarResolucionAprobado;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use DB;

class NotificarResolucion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notificar:resolucion';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notifica resolución';

    /**
     * Create a new command instance.
     *
     * @return void
     */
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
       $fraccionamientos = Fraccionamiento::isActive()->where('estado_id',Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR)->get();

    //    \Log::debug('inicio verificando fraccionamientos en evaluacion');

       foreach($fraccionamientos as $fraccionamiento){

            $sistema_reclamo_papeleta = $this->getResolucion($fraccionamiento);                                

            if($sistema_reclamo_papeleta){             
                \Log::channel('resoluciones')->debug('RESOLUCION'. $sistema_reclamo_papeleta->NRO_DOC_RESPUESTA);
                $sistema_fraccionamiento_papeleta = SistemaFraccionamientoPapeleta::where('ID_PAPELETA',$fraccionamiento->id_papeleta)->first();
                $fraccionamiento->id_fraccionamiento = $sistema_fraccionamiento_papeleta->ID_FRACCIONAMIENTO;
                $fraccionamiento->save();

                if (config('app.env') == 'prod'){
                    $email = 'JOHN.LI@pucp.pe';
                    $emails = ['yavidamian@gmail.com','helmutpardo@gmail.com']; //correos  
                }
        
                if (config('app.env') == 'local'){
                    $email = $fraccionamiento->correo;
                    $emails = ['yavidamian@gmail.com'];
                }                            

                Mail::to($email)
                ->bcc($emails,config('app.name').' - RESOLUCIÓN GENERADA '.$sistema_reclamo_papeleta->NRO_DOC_RESPUESTA)        
                ->queue(new EnviarResolucionAprobado($sistema_fraccionamiento_papeleta->sistema_fraccionamiento,$sistema_reclamo_papeleta->sistema_reclamo));

                //cambio el estado a aprobado
                $fraccionamiento->id_reclamo =  $sistema_reclamo_papeleta->ID_RECLAMO;
                $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_APROBADO;
                $fraccionamiento->save();
            }

       }

    }

    public function getResolucion($fraccionamiento){

        $resolucion = null;

        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::isActive()->where([
            ['ID_PAPELETA',$fraccionamiento->id_papeleta],
            [DB::raw('year(FEC_DOC_RESPUESTA)'),'>',2021]
        ])->first();        

        if($sistema_reclamo_papeleta ){

            $resolucion = $sistema_reclamo_papeleta;                                        
        }

        return $resolucion;
    }    

}
