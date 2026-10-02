<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class NotificarOrdenLiberacion extends Mailable
{
    use Queueable, SerializesModels;


    public $orden_liberacion;    
    public $vehiculo;   
    public $mesTexto;   
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($orden_liberacion,$vehiculo,$mesTexto)
    {
        $this->orden_liberacion = $orden_liberacion;        
        $this->vehiculo = $vehiculo;
        $this->mesTexto = $mesTexto;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $pdf = new PDF;    
        $pdf = PDF::loadView('emails.ordenLiberacionPdf', [
            'orden_liberacion'=> $this->orden_liberacion,             
            'vehiculo'=> $this->vehiculo,
            'mesTexto'=> $this->mesTexto,
        ]);

        return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name'))
            ->view('emails.ordenLiberacion')
            ->attachData($pdf->output(), 'ORDENDELIBERTAD_'.$this->orden_liberacion->nro_ordenlibertad.'.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
