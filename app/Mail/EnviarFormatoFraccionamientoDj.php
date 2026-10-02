<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;


class EnviarFormatoFraccionamientoDj extends Mailable
{
    use Queueable, SerializesModels;

    public $fraccionamiento;        
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($fraccionamiento)
    {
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
        $pdf = PDF::loadView('reporte.fraccionamiento-dj', [
            'fraccionamiento'=> $this->fraccionamiento                   
        ]);

        return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name'))
            ->view('emails.solicitudFraccionamiento')
            ->attachData($pdf->output(), 'SOLICITUD_FRACCIONAMIENTO'.$this->fraccionamiento->id.'.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
