<?php

namespace App\Mail\fraccionamiento;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class NotificarCuotaPorVencer extends Mailable
{
    use Queueable, SerializesModels;

    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");
    public $cuota;
    public $fraccionamiento;
    public $mes;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($cuota,$fraccionamiento)
    {
        $this->cuota = $cuota;        
        $this->fraccionamiento = $fraccionamiento;             
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $fecha = Carbon::parse($this->cuota->FEC_VENCIMIENTO);
        $this->mes = strtolower($this->meses[($fecha->format('n')) - 1]);

        if($this->fraccionamiento->nro_expediente){
            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RECORDATORIO DE PAGO DE CUOTA '.$this->cuota->CODIGO_CUOTA)
            ->view('emails.fraccionamiento.cuota-por-vencer-coactivo');
        }else{
            return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - RECORDATORIO DE PAGO DE CUOTA '.$this->cuota->CODIGO_CUOTA)
            ->view('emails.fraccionamiento.cuota-por-vencer');
        }
       
    }
}
