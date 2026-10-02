<?php

namespace App\Http\Controllers\Papeleta;

use App\ConsultaRealizada;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;

class PapeletaController extends Controller
{
    public function pagoPendiente(Request $request)
    {        
        $this->validate($request,[
            'placa' => 'required',
        ],[
            'placa.required'=>'La placa es requerida'
        ]);

        $placa = $request->placa;    
	
	$existePlaca = DB::connection('sqlsrv_api')->select("
        select 
        *        
        FROM 
            DEPOSITO_Papeleta dp, 
            --PAPELETA P , 
            [SERVCTC-CALLAO4].SAITT.SISTEMA.PAPELETA P,
            DEPOSITO_listapapeletas lp 
        where 
            p.id_papeleta=lp.id_papeleta 
            and dp.int_eliminar=1 
            and dp.id_deposito=lp.id_deposito
            and ltrim(rtrim(dp.placa))='$placa';
        ");

	if(count($existePlaca)==0){
	    return response()->json([
		'data' => '',
                'mensaje'=>'LA PLACA INGRESADA NO SE ENCUENTRA EN NUESTROS REGISTROS',
                'code'=>204
            ],200);
	}          

        //obtener id_deposito por placa
        $liquidacion = DB::connection('sqlsrv_api')->select("
        select 
        '9'+RIGHT('0000000000'+CONVERT(varchar(10),dp.id_deposito),7) as NUMERO
        ,'1010' as CODCAJ
        ,'0' as CODAGE
        ,'5' as TIPOPE        
        ,'0' as ESTADO
        ,case when dp.nombre=NULL or  dp.nombre='' then 'SIN IDENTIFICAR' else dp.nombre end as NOMBRE
        ,case when dp.dni=NULL or  dp.nombre='' then '00000000' else dp.dni end as NUMDOI
        ,dp.placa as CODPRE        
        ,dp.id_deposito        
        FROM 
            DEPOSITO_Papeleta dp, 
            --PAPELETA P , 
            [SERVCTC-CALLAO4].SAITT.SISTEMA.PAPELETA P,
            DEPOSITO_listapapeletas lp 
        where 
            p.id_papeleta=lp.id_papeleta 
            and dp.int_eliminar=1 
            and dp.id_deposito=lp.id_deposito
            AND dp.Estado='PENDIENTE'
            and ltrim(rtrim(dp.placa))='$placa';
        ");
       
	if(count($liquidacion)==0){
	    return response()->json([
		'data' => '',
                'mensaje'=>'NO ESTA PENDIENTE DE PAGO',
                'code'=>205
            ],200);
	} 



            $liquidacion = $liquidacion[0];
            
            $id_deposito = $liquidacion->id_deposito;            

            //calcular pago            
            //$store = DB::connection('sqlsrv_api')->statement('EXEC sp_DEPOSITO_Calculo_liquidacion ?',array($id_deposito));
	    $resultSp = DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC sp_DEPOSITO_Calculo_liquidacion ?',array($id_deposito));
//dd($resultSp);

	    if(count($resultSp)==1){
		if($resultSp[0]->mensaje=='FALTA PAGAR LA PAPELETA '){
			return response()->json([
                		'data'=>'',
			'mensaje'=>$resultSp[0]->mensaje,
                		'code'=>206
                		],200);
		}
		
		if(trim($resultSp[0]->mensaje)=='PAGO DERECHO TUPA'){
			return response()->json([
                		'data'=>'',
			'mensaje'=>$resultSp[0]->mensaje,
                		'code'=>207
                		],200);
		}
			    
	    }
//            dd($store);
                        
            //datos
            $liquidacion_detalle = DB::connection('sqlsrv_api')->select("
             SELECT 
            '9'+RIGHT('0000000000'+CONVERT(varchar(10),de.id_deposito),7) as NUMERO           
            ,par.codigompc as CODRUB            
            ,case when par.codigompc='391' then de.diasinternado  else 1 end  as CANTID
            ,case when par.codigompc='391' then CONVERT(decimal(10,2),ol.monto/de.diasinternado) else ol.monto end as MONRUB           
            ,par.descripcion as TIPOSS
            ,'O' as CODTIP
            ,par.partidampc as CODPRES
            ,par.internompc as CODINTE            
            ,convert(varchar(10),ol.fecharegistrado, 103) as FECREG         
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
                and de.id_deposito='$id_deposito'
            ");
            
            //guardo en consultas realizadas
            $this->storeAuditoriaPapeleta($request, $liquidacion);

            return response()->json([
                'data'=>[
                    'cabecera' => $liquidacion,
                    'detalle'=> $liquidacion_detalle
                ],			 
		'mensaje'=>'CONSULTA REALIZADA CON DATOS DE LIQUIDACION',
                'code' => 200
            ],200);
 }
    
    public function storeAuditoriaPapeleta($request,$liquidacion){
        $model = new ConsultaRealizada;
        $model->liquidacion_id = $liquidacion->NUMERO;
        $model->placa = $request->placa;
        $model->id_deposito = $liquidacion->id_deposito;        
        $model->fecha_hora = Carbon::now();
        $model->user_id = $request->user()->id;
        $model->ip = $request->ip();
        $model->save();
        return;
    }
}
