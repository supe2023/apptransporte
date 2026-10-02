<?php

namespace App\Console\Commands;

use App\ConsultaRealizada;
use App\DepositoReciboPagoTupa;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ConsultarApiCallao extends Command
{    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consultar:apicallao';    

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consulta las liquidaciones efectuadas por caja en la MUNI DEL CALLAO para luego grabar en la tabla DEPOSITO_recibo_pagoTupa del CTC';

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
        \Log::debug('inicio de tarea consultar api callao');

        //obtengo el listado de consultas realizadas a la API CTC 
        $consultas_realizadas = ConsultaRealizada::all();

        foreach($consultas_realizadas as $consulta){


            //verifico que no este registrado
            $model = DepositoReciboPagoTupa::where('id_deposito',$consulta->id_deposito)->first();

            if(!$model){

                $parametro = $consulta->liquidacion_id;

                //consumo API CALLAO
                $respuesta = $this->consultarApiCallao($parametro);

                //condición 
                if($respuesta){
                                
                    try{

                        DB::beginTransaction();

                        $model = new DepositoReciboPagoTupa;
                        $model->id_deposito = $consulta->id_deposito;
                        $model->recibopago = $respuesta->recibopago;
                        $model->monto_certigravamen = $respuesta->monto_certigravamen;
                        $model->monto_derechotramite = $respuesta->monto_derechotramite;
                        $model->monto_derechogrua = $respuesta->monto_derechogrua;
                        $model->monto_guardiania = $respuesta->monto_guardiania;
                        $model->int_eliminar = 1;
                        $model->fecha_pago = $respuesta->fecha_pago;
                        $model->fecha_registro = Carbon::now();
                        $model->save();

                        //desactivo en consultas realizadas
                        $consulta->delete();

                        \Log::debug('handle ConsultarApiCallao ' .' OK '.$consulta->id_deposito); 

                        DB::commit();                    
        
                    }catch(\Exception $e){
                        DB::rollBack();
                        \Log::debug('handle ConsultarApiCallao' . $e->getMessage());       
                        return;
                    }                                        
                }

            }else{
                //desactivo en consultas realizadas
                $consulta->delete();
            }
        } 

        \Log::debug('fin de tarea consultar api callao'); 
    }

    public function consultarApiCallao($parametro){

        $url = 'http://localhost:8018/apictc/api/consultaapicallao';

        $http = new \GuzzleHttp\Client([
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer',
            ]
        ]);

        $body['name'] = $parametro;

        try {

            $request = $http->post($url,$body);            
                
            $response = json_decode((string) $request->getBody());

            return $response;            

        } catch (\GuzzleHttp\Exception\BadResponseException $e) {                           
            \Log::debug('consultarApiCallao' . $e->getCode());   
            return;
        }
    }
}
