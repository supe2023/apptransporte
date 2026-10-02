<?php

namespace App\Mail\fraccionamiento;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactoConsolidado extends Mailable
{
    use Queueable, SerializesModels;

    public $data;        
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data  = $data;                
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config('mail.username'), config('app.name'))
            ->subject(config('app.name').' - CONTACTO CONSOLIDADO '.date('d/m/Y'))
            ->view('emails.fraccionamiento.contacto-consolidado');
    }
}
