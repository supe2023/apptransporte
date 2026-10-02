<?php

namespace App\Mail\fraccionamiento;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class EnviarResolucionAprobado extends Mailable
{
    use Queueable, SerializesModels;

    public $sistema_reclamo;
    public $sistema_fraccionamiento;
    public $fraccionamiento;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($sistema_fraccionamiento,$sistema_reclamo,$fraccionamiento)
    {
        $this->sistema_fraccionamiento = $sistema_fraccionamiento;
        $this->sistema_reclamo = $sistema_reclamo;
        $this->fraccionamiento = $fraccionamiento;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $pdf = new PDF;

        if($this->sistema_reclamo->sistema_reclamo_papeleta->sistema_papeleta->NRO_EXPEDIENTE){

            $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-coactivo-aprobado', [
                'sistema_reclamo'=>$this->sistema_reclamo,
                'sistema_fraccionamiento'=>$this->sistema_fraccionamiento
            ]);

            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RESOLUCIÓN GENERADA '.$this->sistema_reclamo->sistema_reclamo_papeleta->NRO_DOC_RESPUESTA)
            ->view('emails.fraccionamiento.resolucion-coactivo-aprobado')
            ->attachData($pdf->output(), 'RESOLUCION-'.$this->sistema_reclamo->sistema_reclamo_papeleta->NRO_DOC_RESPUESTA.'.pdf', [
                'mime' => 'application/pdf',
            ]);

        }else{
            $pdf = PDF::loadView('reporte.fraccionamiento.resolucion-aprobado', [
                'sistema_reclamo'=>$this->sistema_reclamo,
                'sistema_fraccionamiento'=>$this->sistema_fraccionamiento,
                'fraccionamiento' => $this->fraccionamiento
            ]);

            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RESOLUCIÓN GENERADA '.$this->sistema_reclamo->sistema_reclamo_papeleta->NRO_DOC_RESPUESTA)
            ->view('emails.fraccionamiento.resolucion-aprobado')
            ->attachData($pdf->output(), 'RESOLUCION-'.$this->sistema_reclamo->sistema_reclamo_papeleta->NRO_DOC_RESPUESTA.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }
    }
}
