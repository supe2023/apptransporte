<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class EnviarSolicitudFraccionamiento extends Mailable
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
        ->subject(config('app.name').' - SOLICITUD DE FRACCIONAMIENTO '.$this->fraccionamiento->papeleta)
        ->view('emails.solicitudFraccionamiento');

        foreach($this->fraccionamiento->fraccionamiento_file as $value){
            $email->attachFromStorageDisk('fraccionamiento',$this->fraccionamiento->id.'/'.$value->nombre);
        }                           

        return $email;

    }
}
