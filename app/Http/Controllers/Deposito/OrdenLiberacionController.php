<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoPapeleta;
use App\Http\Controllers\Controller;
use App\Mail\NotificarOrdenLiberacion;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;
use PDF;
use Carbon\Carbon;
use stdClass;

class OrdenLiberacionController extends Controller
{
    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");

    public function index(Request $request){

	$resultSp = DB::connection('sqlsrv_api')->statement('EXEC sp_DEPOSITO_Cambiarestado_Ordenliberacion_RealizoPago');

        $data = DepositoPapeleta::where([
            ['int_eliminar',1],
            ['situacion','SOLICITA ORDEN LIBERTAD'],
        ])
        ->orderBy('id_deposito','DESC')
        ->take(10)
        ->get();

        // $data  = DB::connection('sqlsrv_api')->select("
        // Select lp.id_papeleta , dp.id_deposito ,  Convert(Varchar(10),fechapagotupa,103) fecpago , Dp.papeleta , '' cod_infraccion, fechapap
        // fecpape , dp.placa ,  ''   motor, Rtrim(ltrim(nombre)) nombre , isnull(lp.insoluto,0) montopap , Convert(varchar(10),fechaingreso,103)
        // fechainternado , Case when Isnull(fechapagotupa,'')<>'' then 'CANCELADO' else 'PENDIENTE' end Estado ,
        //     'cert_grav'=(select isnull(sum(isnull(monto,0)),0) from DEPOSITO_OrdenLiberacion where cod_orden='007' and id_deposito=dp.id_deposito and int_eliminar=1)
        // , 'der_tramite'=(select isnull(sum(isnull(monto,0)),0) from DEPOSITO_OrdenLiberacion where cod_orden='006' and
        // id_deposito=dp.id_deposito and int_eliminar=1), 'der_grua'=(select isnull(sum(isnull(monto,0)),0) from DEPOSITO_OrdenLiberacion where cod_orden='009'
        // and id_deposito=dp.id_deposito and int_eliminar=1), 'der_guardia'=(select isnull(sum(isnull(monto,0)),0)
        // from DEPOSITO_OrdenLiberacion where
        // cod_orden='008' and id_deposito=dp.id_deposito and int_eliminar=1), 'totalderecho'=(select isnull(sum(isnull(monto,0)),0)
        // from DEPOSITO_OrdenLiberacion where cod_orden in('007','008','006','009') and id_deposito=dp.id_deposito and int_eliminar=1),
        // diasinternado diasinter,
        // dp.situacion,
        // Convert(varchar(10),fechaingreso,103) as fechaingreso,
        // Convert(varchar(10),fechaliberado,103) as fechaliberado,
        // gravamen,
        // ol,
        // guardiania,
        // grua,
        // diasinternado,
        // iteminternado
        // FRom DEPOSITO_Papeleta dp, DEPOSITO_listapapeletas lp
        // where   dp.int_eliminar=1  and dp.id_deposito=lp.id_deposito and situacion='ORDEN LIBERADO'
        // order by dp.id_deposito desc
        // ");

        return response()->json($data);
    }

    public function aprobarOrdenLiberacion(Request $request){

        $data = 'ok';
        $nro_ordenlibertad = DB::connection('sqlsrv_api')->select("Select isnull(max(nro_ordenlibertad),0)+1 as nro_ordenlibertad from deposito_Papeleta");
        $nro_ordenlibertad = (int)$nro_ordenlibertad[0]->nro_ordenlibertad;
	\Log::channel('orden_liberacion')->debug('fecha'.date('Y-m-d H:i:s'));
	\Log::channel('orden_liberacion')->debug('max nro_ordenlibertad generada'.$nro_ordenlibertad);
	\Log::channel('orden_liberacion')->debug('id_deposito a actualizar'.$request->id_deposito);
        $data = DB::connection('sqlsrv_api')
        ->table('deposito_Papeleta ')
        ->where('id_deposito ', $request->id_deposito)
        ->update([
            'Situacion' => 'ORDEN LIBERADO',
            'nro_ordenlibertad' => $nro_ordenlibertad
        ]);
	\Log::channel('orden_liberacion')->debug('update nro_ordenlibertad'.$nro_ordenlibertad);
        $orden_liberacion = DB::connection('sqlsrv_api')
        ->table('deposito_Papeleta ')
        ->where('id_deposito ', $request->id_deposito)->first();
	\Log::channel('orden_liberacion')->debug('notifica'.$orden_liberacion->nro_ordenlibertad);
        //'JOHN.LI@pucp.pe'
        //'helmutpardo@gmail.com'
	$emails = ['luiscaicedompc@gmail.com','sistemassupe@municallao.gob.pe']; //correos

        if($orden_liberacion->correo){
       		array_push($emails,$orden_liberacion->correo);
        }

        $vehiculoOK = null;
        $vehiculo = DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC SP_DEPOSITO_REPLIQUIDACION ?',array($request->id_deposito));

        $vehiculoOK = null;

        if(count($vehiculo)>0){
            $vehiculoOK = $vehiculo[0];
        }

        $fecha = Carbon::parse($vehiculoOK->fechaliberado);
        $mesTexto = strtolower($this->meses[($fecha->format('n')) - 1]);

        Mail::to($emails)
        ->queue(new NotificarOrdenLiberacion($orden_liberacion,$vehiculoOK,$mesTexto));

        return response()->json(['data'=>$data],200);
    }

    public function test($id){

        $orden_liberacion = DB::connection('sqlsrv_api')
        ->table('deposito_Papeleta ')
        ->where('id_deposito ', $id)->first();

        $vehiculoOK = null;
        $vehiculo = DB::connection('sqlsrv_api')->select("
        select * from [SERVCTC-CALLAO4].SAITT.SISTEMA.PAPELETA where NRO_PAPELETA='$orden_liberacion->papeleta';
        ");

        if(count($vehiculo)>0){
            $vehiculoOK = $vehiculo[0];
        }

        setlocale(LC_TIME, config('app.locale'));
        Carbon::setUTF8(true);
        $fecha = Carbon::now();
        $mesTexto = $fecha->formatLocalized('%B');
        //dd($mesTexto);
        $pdf = new PDF;
        $pdf = PDF::loadView('emails.ordenLiberacionPdf', [
            'orden_liberacion'=> $orden_liberacion,
            'vehiculo'=>$vehiculoOK ,
            'mesTexto'=>ucwords($mesTexto)
        ]);

        return $pdf->stream();
    }

    public function solicitaOrdenLibertad(Request $request){

        $response = DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC Sp_Solicita_orden_libertad ?',array($request->id_deposito));
        $respuesta = $response[0]->Resultado;

        return response()->json($respuesta,200);
    }



}
