<?php

namespace App\Mail\fraccionamiento;

use App\Detalle;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Contacto extends Mailable
{
    use Queueable, SerializesModels;

    public $papeleta;    
    public $mensaje;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($papeleta,$mensaje)
    {
        $this->papeleta  = $papeleta;        
        $this->mensaje = $mensaje;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - CONTACTO '.$this->papeleta->NRO_PAPELETA)
            ->view('emails.fraccionamiento.contacto');
    }
}
