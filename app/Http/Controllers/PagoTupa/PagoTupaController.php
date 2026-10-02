<?php

namespace App\Http\Controllers\PagoTupa;

use App\ConsultaRealizada;
use App\DepositoReciboPagoTupa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class PagoTupaController extends Controller
{
    public function registrar(Request $request){

        $this->validate($request,[
            'numero_liquidacion' => ['required'],
	    'fecha'=> 'required|date',
            'numero_recibo' => 'required',
            'fecha_hora'=> 'required',
            'monto_total'=> 'required'
        ]);

        // dd($request->liquidacion_id);
         //verifico que no este registrado
        $consulta_realizada = ConsultaRealizada::where('liquidacion_id',$request->numero_liquidacion)->first();

	if(!$consulta_realizada){
	  return response()->json([
                'data'=>'',
                'mensaje'=>'NUMERO DE LIQUIDACION NO REGISTRADO',
                'code'=>201
            ],200);
	}

        $model = DepositoReciboPagoTupa::where('id_deposito',$consulta_realizada->id_deposito)
        ->whereNull('fecha_eliminado')->first();

         if(!$model){

            $consulta_realizada_detalle = DB::connection('sqlsrv_api')->select("
             SELECT
             par.codigompc as CODRUB
            ,ol.monto as MONRUB
            from
                DEPOSITO_OrdenLiberacion ol,
                tbm_registroparametros  par,
                deposito_papeleta de
            where de.id_deposito=ol.id_deposito
                and ol.int_eliminar=1
                and de.int_eliminar=1
                and grupodatos='REQULI'
                AND itemgrupo=cod_orden
                and isnull(ol.monto,0)<>0
                and de.id_deposito=ol.id_deposito
                and de.estado='PENDIENTE'
                and de.id_deposito='$consulta_realizada->id_deposito'
            ");

            $monto_certigravamen = 0;
            $monto_derechotramite = 0;
            $monto_derechogrua = 0;
            $monto_guardiania= 0;
            $monto_total = 0;

            foreach($consulta_realizada_detalle as $key => $value){

                //K01 = Pago por Certificado de Gravamen (S/ 5.50)
                if($value->CODRUB=='K01'){
                    $monto_certigravamen = $value->MONRUB;
                }
                //391 = Pago derecho de tramite servicio de guardiania
                if($value->CODRUB=='391'){
                    $monto_guardiania = $value->MONRUB;
                }
                //234 = Pago del derecho de tramite Orden de libertad
                if($value->CODRUB=='234'){
                    $monto_derechotramite = $value->MONRUB;
                }
                //K13 = Pago derecho de tramite servicio de uso de grua
                if($value->CODRUB=='K13'){
                    $monto_derechogrua = $value->MONRUB;
                }

                $monto_total+=$value->MONRUB;
            }
            //dd();

            $monto_total = $monto_total;
            $monto_total_enviado = $request->monto_total;
//	    dd($monto_total);
            if(round($monto_total_enviado, 2) != round($monto_total, 2)){
                return response()->json([
                    'data'=>'',
		    'mensaje'=>'EL MONTO TOTAL DE PAGO '.$request->monto_total.' NO COINCIDE CON EL MONTO TOTAL DE LIQUIDACION '.$monto_total,
                    'code'=>244
                ],422);
            }
             //condición
            try{

                DB::beginTransaction();

                $model = new DepositoReciboPagoTupa;
                $model->id_deposito = $consulta_realizada->id_deposito;
                $model->recibopago = $request->numero_recibo;
                $model->monto_certigravamen = $monto_certigravamen;
                $model->monto_derechotramite = $monto_derechotramite;
                $model->monto_derechogrua = $monto_derechogrua;
                $model->monto_guardiania = $monto_guardiania;
                $model->monto_total = $monto_total;
                $model->int_eliminar = 1;
                $model->fecha_pago = Carbon::parse($request->fecha_hora)->format('Y-m-d H:i:s.v');
                $model->fecha_registro = Carbon::now()->format('Y-m-d H:i:s.v');
                $model->save();


                \Log::channel('apictc')->debug('pago registrado '.$model->id_itempago);

                DB::commit();

                return response()->json([
                    'data'=>['id_pago'=>$model->id_itempago],
		    'mensaje'=>'REGISTRO DE PAGO TUPA EXITOSO',
                    'code'=>200
                ],200);

            }catch(\Exception $e){
                DB::rollBack();
                \Log::channel('apictc')->debug('error al registrar pago' . $e->getMessage());
                return response()->json([
                    'data'=>'',
                    'mensaje'=>'Algo salió mal en el servidor al momento de registrar en la DB',
                    'code'=>$e->getCode()
                ]);
            }
         }else{
            return response()->json([
                'data'=>'',
                'mensaje'=>'RECIBO YA REGISTRADO',
                'code'=>204
            ],200);
         }
    }

    public function extornar(Request $request){

        $this->validate($request,[
            'numero_recibo' => 'required',
	        'usuario'=> 'required',
            'fecha_hora'=> 'required'
        ]);

	\Log::channel('apictc')->debug('extorno '.$request->numero_recibo);

        $depositoPagoTupa = DepositoReciboPagoTupa::where('recibopago',$request->numero_recibo)
        ->whereNull('fecha_eliminado')->first();

        if(!$depositoPagoTupa){
            return response()->json([
                'data'=>'',
                'mensaje'=>'RECIBO NO REGISTRADO',
                'code'=>204
            ],200);
        }

        $depositoPagoTupa->fecha_eliminado = Carbon::parse($request->fecha_hora)->format('Y-m-d H:i:s.v');
	$depositoPagoTupa->int_eliminar = 0;
        $depositoPagoTupa->save();

        return response()->json([
            'data'=>'',
            'mensaje'=>'EXTORNO REALIZADO CORRECTAMENTE',
            'code'=>200
        ],200);
    }
}
