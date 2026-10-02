<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnviarSolicitudDesaprobada extends Mailable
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

        $email = $this->from(config('mail.username'), config('app.name'))
        ->subject(config('app.name').' - SOLICITUD DESAPROBADA '.$this->fraccionamiento->papeleta)
        ->view('emails.solicitudFraccionamientoDesaprobada');

        foreach($this->fraccionamiento->fraccionamiento_file as $value){
            $email->attachFromStorageDisk('fraccionamiento',$this->fraccionamiento->id.'/'.$value->nombre);
        }                           

        return $email;

    }
}
