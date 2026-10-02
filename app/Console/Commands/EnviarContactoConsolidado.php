<?php

namespace App\Console\Commands;

use App\FraccionamientoContacto;
use App\Mail\fraccionamiento\ContactoConsolidado;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EnviarContactoConsolidado extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fraccionamiento:enviar-contacto-consolidado';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envia consolidado de contacto en fraccionamiento';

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
        $data = FraccionamientoContacto::isActive()->orderBy('id','ASC')->get();

        if(count($data)>0){

            if (config('app.env') == 'prod'){
                $email = 'legal.reclamos.ctc@gmail.com';            
            }
    
            if (config('app.env') == 'local'){            
                $email = 'yavidamian@gmail.com';
            } 

            Mail::to($email)               
            ->queue(new ContactoConsolidado($data));

            FraccionamientoContacto::where('int_eliminar', 1)->update(['int_eliminar' => 0]);

            \Log::channel('fraccionamientos')->debug('CONTACTO MASIVO '. Carbon::now());
        }        
    }
}
