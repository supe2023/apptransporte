<?php

namespace App\Mail\fraccionamiento;

use App\Fraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\Models\SERVCTCCALLAO4\SistemaResolucion;
use App\ResolucionPerdida;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use PDF;

class EnviarResolucionPerdida extends Mailable
{
    use Queueable, SerializesModels;

    public $resolucion_perdida; 
    public $sistema_reclamo;   
    public $sistema_fraccionamiento_cuota;
    public $sistema_papeleta;

    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($resolucion_perdida)
    {
        $this->resolucion_perdida = $resolucion_perdida;           
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {                     
        $this->sistema_reclamo = SistemaReclamo::find($this->resolucion_perdida->id_reclamo);
        $this->sistema_fraccionamiento_cuota = SistemaFraccionamientoCuota::find($this->resolucion_perdida->id_fraccionamiento_cuota);
        $this->sistema_papeleta = SistemaPapeleta::find($this->resolucion_perdida->id_papeleta);

        $fecha = Carbon::parse($this->resolucion_perdida->fec_resolucion);
        $mes = strtolower($this->meses[($fecha->format('n')) - 1]);

        $pdf = new PDF;
    
        if($this->sistema_papeleta->NRO_EXPEDIENTE){

            $formatterES = new \NumberFormatter("es", \NumberFormatter::SPELLOUT);
            $periodo = $formatterES->format(Carbon::parse($this->sistema_reclamo->sistema_reclamo_papeleta->FEC_DOC_RESPUESTA)->format('Y'));
            $dia = $formatterES->format(Carbon::parse($this->sistema_reclamo->sistema_reclamo_papeleta->FEC_DOC_RESPUESTA)->format('d'));

            $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-coactivo-perdida',[
                'resolucion_perdida'=>$this->resolucion_perdida,                
                'sistema_reclamo'=>$this->sistema_reclamo,  
                'sistema_fraccionamiento_cuota'=>$this->sistema_fraccionamiento_cuota,
                'sistema_papeleta'=>$this->sistema_papeleta,
                'mes'=>$mes,
                'periodo'=>$periodo,
                'dia'=>$dia
            ]);

            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RESOLUCIÓN DE PERDIDA DE FRACCIONAMIENTO  '.$this->resolucion_perdida->nro_resolucion)
            ->view('emails.fraccionamiento.resolucion-perdida-coactivo')
            ->attachData($pdf->output(), 'RESOLUCION-PERDIDA'.$this->resolucion_perdida->nro_resolucion.'.pdf', [
                'mime' => 'application/pdf',
            ]);

        }else{
            $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-perdida',[
                'resolucion_perdida'=>$this->resolucion_perdida,                
                'sistema_reclamo'=>$this->sistema_reclamo,  
                'sistema_fraccionamiento_cuota'=>$this->sistema_fraccionamiento_cuota,
                'sistema_papeleta'=>$this->sistema_papeleta,
                'mes'=>$mes
            ]);

            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RESOLUCIÓN DE PERDIDA DE FRACCIONAMIENTO  '.$this->resolucion_perdida->nro_resolucion)
            ->view('emails.fraccionamiento.resolucion-perdida')
            ->attachData($pdf->output(), 'RESOLUCION-PERDIDA'.$this->resolucion_perdida->nro_resolucion.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }        
    }
}
