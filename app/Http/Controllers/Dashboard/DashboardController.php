<?php

namespace App\Http\Controllers\Dashboard;

use App\DepositoPapeleta;
use App\Detalle;
use App\Fraccionamiento;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Excel;
use App\Exports\FraccionamientoExport;

class DashboardController extends Controller
{    

    public function papeletaSegunSituacion(Request $request){

        $labels = [];
        $values = [];        
        $dataok = [];

        $fechaDesde = Carbon::parse($request->fechaDesde)->format('d/m/Y');
        $fechaHasta = Carbon::parse($request->fechaHasta)->format('d/m/Y');

        $data = DB::connection('sqlsrv_api')->select("
        SELECT Estado as estado,
        SUM(insoluto) as monto,
        COUNT(*) as cantidad
        FROM [DEPOSITO_Papeleta]
        where fechaingreso between Convert(datetime ,'$fechaDesde') and Convert(datetime ,'$fechaHasta')        
        group by Estado
        order by 3 desc"
        );

        // $collection = collect($data);

        // $grouped = $collection->groupBy('estado');

        // $grouped = $grouped->toArray();

        // foreach($grouped as $key => $value){            

        //     $cantidad = 0;  
        //     $monto = 0;  
            
        //     foreach($value as $value1){                
        //         $cantidad += $value1->cantidad;
        //         $monto += $value1->monto;   
        //     }
        //     $values[] = round($monto,2); 
        //     $labels[] = $key.'/'.$cantidad;       
        // }    
        
        foreach ($data as $value) {                       
           // $values[] = round($value->monto,2);
		//$labels[] = $value->estado.' (cant. '.$value->cantidad.')';            
	    $color = 'blue';

            if($value->estado=='CANCELADO'){
                $color = '#8bb271';
            }

            if($value->estado=='PENDIENTE'){
                $color = '#EF5350';
            }

            if($value->estado=='INTERNADO'){
                $color = '#78909C';
            }

            $values[] = ['value'=>round($value->monto,2),'itemStyle'=>['color'=>$color]];
            $labels[] = $value->estado.' (cant. '.$value->cantidad.')';
        }

        $dataok['labels'] = $labels;
        $dataok['values'] = $values;                

        return response()->json(['data'=>$dataok],200);
    }

    public function papeletaSegunMes(Request $request){

        $labels = [];
        $values = [];        
        $dataok = [];

        $fechaDesde = Carbon::parse($request->fechaDesde)->format('d/m/Y');
        $fechaHasta = Carbon::parse($request->fechaHasta)->format('d/m/Y');

        $data = DB::connection('sqlsrv_api')->select("
        SELECT DATENAME (MONTH, DATEADD(MONTH, MONTH(fechaingreso) - 1,'1900-01-01'))  as mes,
        SUM(insoluto) as monto,
        COUNT(*) as cantidad,
        MONTH(fechaingreso) as mes_numero
        FROM [DEPOSITO_Papeleta]
        where fechaingreso between Convert(datetime ,'$fechaDesde') and Convert(datetime ,'$fechaHasta')
        group by MONTH(fechaingreso)
        order by MONTH(fechaingreso) ASC"
        );
       
        foreach ($data as $value) {                       
            $values[] = round($value->monto,2);
            $labels[] = substr($value->mes,0,3).' (cant. '.$value->cantidad.')';            
        }

        $dataok['labels'] = $labels;
        $dataok['values'] = $values;            

        return response()->json(['data'=>$dataok],200);
    }

    public function detalle(Request $request) {                           
        $data = DepositoPapeleta::isActive()->with('lista_papeleta','tipo_vehiculo')->where(function($q)use($request){
           
            if($request->campo=='ingresados'){
                $q = $q->where([
                    [DB::raw('YEAR(fechaingreso)'),$request->periodo],
                    [DB::raw('MONTH(fechaingreso)'),$request->valor]
                ]);
            }

            if($request->campo=='retirados'){
                $q = $q->where([
                    [DB::raw('YEAR(fechaliberado)'),$request->periodo],
                    [DB::raw('MONTH(fechaliberado)'),$request->valor],
                    ['situacion','ORDEN LIBERADO'],
                ]);
            }

            if($request->campo=='xmesxdiaingresados'){
                $q = $q->where([
                    [DB::raw('YEAR(fechaingreso)'),$request->periodo],
                    [DB::raw('MONTH(fechaingreso)'),$request->mes],
                    [DB::raw('DAY(fechaingreso)'),$request->valor],
                ]);
            }

            if($request->campo=='xmesxdiaretirados'){
                $q = $q->where([
                    [DB::raw('YEAR(fechaliberado)'),$request->periodo],
                    [DB::raw('MONTH(fechaliberado)'),$request->mes],
                    [DB::raw('DAY(fechaliberado)'),$request->valor],
                    ['situacion','ORDEN LIBERADO'],
                ]);
            }

            if($request->campo=='recaudacion_tipovehiculo'){
                $q = $q->where([          
                    [DB::raw('YEAR(fechaliberado)'),$request->periodo],
                    [DB::raw('MONTH(fechaliberado)'),$request->mes],          
                    ['tipovehiculo',$request->valor],                    
                    ['estado','CANCELADO'],
                ]);
            }

            if($request->campo=='xmesxdiaxtipvehingresados'){
                $q = $q->where([          
                    [DB::raw('YEAR(fechaingreso)'),$request->periodo],
                    [DB::raw('MONTH(fechaingreso)'),$request->mes],          
                    ['tipovehiculo',$request->valor],                                        
                ]);
            }

            return $q;
        })
        ->orderBy('fechaingreso','DESC')
        ->get();        
                  
        return response()->json($data);
    }
/*
    public function vehiculosIngresados(Request $request){        
        $total = 0;
        $labels = [];
        $values = [];
        $data = DB::connection('sqlsrv_api')->select("
        select          
        m.id
        ,m.descripcion as mes
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%a' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as A
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%vm' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as VM
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%ac' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as AC
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%p' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as P
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%b' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as B
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where papeleta like '%ras' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as RAS
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where not (papeleta like'%a' or papeleta like '%vm' or papeleta like '%ac' or  papeleta like '%p' or papeleta like '%ras' or papeleta like '%b') and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as OTROS
        ,(select COUNT(*) from [DEPOSITO_Papeleta] where month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1) as total
        from mes m
        order by m.id asc"
        );

        foreach($data as $value){            
            $total +=$value->total;
            $labels[] = $value->mes;
            $values[] = $value->total;
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total,
            'labels'=>$labels,
            'values'=>$values
        ],200);
    }
*/


    public function vehiculosIngresados(Request $request){        
        $total = 0;
        $labels = [];
        $values = [];
        $data = DB::connection('sqlsrv_api')->select("
        select          
        m.id
        ,m.descripcion as mes
        ,(select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'A'
        and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 		
        ) as A
        ,(
        select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'VM' and month(fechaingreso)=m.id and 	
        YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as VM
        ,(select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'AC' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as AC
        ,(select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'P' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as P
        ,(select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'B' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as B
        ,(select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap = 'RAS' and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 ) as RAS,
        (select COUNT(*) from [DEPOSITO_Papeleta] dp
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where dpl.tipopap NOT IN ('A','VM','AC','P','B','RAS')  and month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1 
        ) as OTROS
        ,(select COUNT(*) from [DEPOSITO_Papeleta]  DP
        inner join DEPOSITO_listapapeletas as dpl 
        on dp.id_deposito=dpl.id_deposito
        where month(fechaingreso)=m.id and YEAR(fechaingreso)='$request->periodo' and int_eliminar=1) as total
        from mes m
        order by m.id asc "
        );

        foreach($data as $value){            
            $total +=$value->total;
            $labels[] = $value->mes;
            $values[] = $value->total;
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total,
            'labels'=>$labels,
            'values'=>$values
        ],200);
    }



    public function vehiculosIngresadosVehiculos(Request $request){
        $total = 0;
        $labels = [];
        $values = [];
        $data = DB::connection('sqlsrv_api')->select("
        select 
        dp.tipovehiculo as tipovehiculo_id
        ,CASE dp.tipovehiculo WHEN '001' THEN 'VEH. MENOR'
        WHEN '002' THEN 'VEH. AUTO'
        WHEN '003' THEN 'VEH. MAYOR' END as tipovehiculo
        ,sum(case dpl.tipopap when 'A' then 1 else 0 end) as A
        ,sum(case dpl.tipopap when 'VM' then 1 else 0 end) as VM
        ,sum(case dpl.tipopap when 'AC' then 1 else 0 end) as AC
        ,sum(case dpl.tipopap when 'P' then 1 else 0 end) as P
        ,sum(case dpl.tipopap when 'B' then 1 else 0 end) as B
        ,sum(case dpl.tipopap when 'RAS' then 1 else 0 end) as RAS
        ,sum(case when dpl.tipopap not in ('A','VM','AC','P','B','RAS') then 1 else 0 end) as OTROS
        ,COUNT(*) as total
        from deposito_papeleta as dp
        inner join DEPOSITO_listapapeletas  as dpl on dp.id_deposito=dpl.id_deposito
        where year(dp.fechaingreso)='$request->periodo' and MONTH(dp.fechaingreso)='$request->mes' and int_eliminar=1
        group by dp.tipovehiculo"
        );

        foreach($data as $value){            
            $total +=$value->total;            
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total,            
        ],200);
    }

    public function vehiculosRetirados(Request $request){
        $dataOk = [];
        $total = 0;
        $labels = [];
        $values = [];
        $periodo_anterior = $request->periodo-1;
        $data = DB::connection('sqlsrv_api')->select("
        select 
        m.id
        ,m.descripcion as mes
		,(SELECT      
               count(*)                  
            FROM [DEPOSITO_Papeleta]
            where 
            situacion='ORDEN LIBERADO'            
            and YEAR(fechaingreso)<='$periodo_anterior'
			and YEAR(fechaliberado)='$request->periodo'
            and int_eliminar=1 and MONTH(fechaliberado)=m.id )  AS pa
        , sum(CASE WHEN dp.mes_ingresado =  1  THEN 1 else 0 END)  AS enero
        , SUM(CASE WHEN dp.mes_ingresado =  2  THEN 1 else 0 END)  AS febrero
        , SUM(CASE WHEN dp.mes_ingresado =  3  THEN 1 else 0 END)  AS marzo
        , SUM(CASE WHEN dp.mes_ingresado =  4  THEN 1 else 0 END)  AS abril
        , SUM(CASE WHEN dp.mes_ingresado =  5  THEN 1 else 0 END)  AS mayo
        , SUM(CASE WHEN dp.mes_ingresado =  6  THEN 1 else 0 END)  AS junio
        , SUM(CASE WHEN dp.mes_ingresado =  7  THEN 1 else 0 END)  AS julio
        , SUM(CASE WHEN dp.mes_ingresado =  8  THEN 1 else 0 END)  AS agosto
        , SUM(CASE WHEN dp.mes_ingresado =  9  THEN 1 else 0 END)  AS setiembre
        , SUM(CASE WHEN dp.mes_ingresado =  10  THEN 1 else 0 END)  AS octubre
        , SUM(CASE WHEN dp.mes_ingresado =  11  THEN 1 else 0 END)  AS noviembre
        , SUM(CASE WHEN dp.mes_ingresado =  12  THEN 1 else 0 END)  AS diciembre
        , sum(CASE WHEN dp.mes_ingresado =  1  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  2  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  3  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  4  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  5  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  6  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  7  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  8  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  9  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  10  THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  11 THEN 1 else 0 END)+
        sum(CASE WHEN dp.mes_ingresado =  12 THEN 1 else 0 END)+(SELECT      
               count(*)                  
            FROM [DEPOSITO_Papeleta]
            where 
            situacion='ORDEN LIBERADO'            
            and YEAR(fechaingreso)<='$periodo_anterior'
			and YEAR(fechaliberado)='$request->periodo'
            and int_eliminar=1 and MONTH(fechaliberado)=m.id ) AS total
        from mes m
        left join (
            SELECT      
                MONTH(fechaingreso) as mes_ingresado
                ,MONTH(fechaliberado) mes_liberado                   
            FROM [DEPOSITO_Papeleta]
            where 
            situacion='ORDEN LIBERADO'            
            and YEAR(fechaingreso)='$request->periodo'
            and int_eliminar=1 
        )dp on m.id=dp.mes_liberado
       and m.id>=dp.mes_ingresado


        group by m.descripcion,m.id
        order by m.id asc 
      "
        );        	  

        foreach($data as $value){            

            $total +=$value->total;
            $labels[] = $value->mes;
            $values[] = $value->total;
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total,
            'labels'=>$labels,
            'values'=>$values
        ],200);
    }

    public function byDiasIngresados(Request $request){        
           
        $data = DB::connection('sqlsrv_api')->select("
        select 
        day(fechaingreso) as dia
        ,sum(case dpl.tipopap when 'A' then 1 else 0 end) as A
        ,sum(case dpl.tipopap when 'VM' then 1 else 0 end) as VM
        ,sum(case dpl.tipopap when 'AC' then 1 else 0 end) as AC
        ,sum(case dpl.tipopap when 'P' then 1 else 0 end) as P
        ,sum(case dpl.tipopap when 'B' then 1 else 0 end) as B
        ,sum(case dpl.tipopap when 'RAS' then 1 else 0 end) as RAS
        ,sum(case when dpl.tipopap not in ('A','VM','AC','P','B','RAS') then 1 else 0 end) as OTROS
        ,COUNT(*) as total
        from deposito_papeleta as dp
        inner join DEPOSITO_listapapeletas  as dpl on dp.id_deposito=dpl.id_deposito
        where year(dp.fechaingreso)='$request->periodo' 
        and int_eliminar=1           
        and month(fechaingreso)='$request->mes'
        group by day(fechaingreso)
        order by day(fechaingreso) asc
        "
        );          

        $total = 0;   

        foreach($data as $value){            

            $total +=$value->total;
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total
        ],200);
    }

    public function byDiasRetirados(Request $request){
                   
        $data = DB::connection('sqlsrv_api')->select("
        select 
        day(fechaliberado) as dia
        ,sum(case dpl.tipopap when 'A' then 1 else 0 end) as A
        ,sum(case dpl.tipopap when 'VM' then 1 else 0 end) as VM
        ,sum(case dpl.tipopap when 'AC' then 1 else 0 end) as AC
        ,sum(case dpl.tipopap when 'P' then 1 else 0 end) as P
        ,sum(case dpl.tipopap when 'B' then 1 else 0 end) as B
        ,sum(case dpl.tipopap when 'RAS' then 1 else 0 end) as RAS
        ,sum(case when dpl.tipopap not in ('A','VM','AC','P','B','RAS') then 1 else 0 end) as OTROS
        ,COUNT(*) as total
        from deposito_papeleta as dp
        inner join DEPOSITO_listapapeletas  as dpl on dp.id_deposito=dpl.id_deposito
        where year(dp.fechaliberado)='$request->periodo' 
        and int_eliminar=1
        and situacion='ORDEN LIBERADO'   
        and month(fechaliberado)='$request->mes'
        group by day(fechaliberado)
        order by day(fechaliberado) asc
        "
        );        

        $total = 0;    

        foreach($data as $value){            

            $total +=$value->total;
        }

        return response()->json([
            'data'=>$data,
            'total'=>$total
        ],200);
    }

    public function resumenVehiculosIR(Request $request){
        $data = [];
        $total_ingreso = 0;
        $total_salida = 0;
        $labels = [];
        $ingresos = [];
        $salidas = [];

        $dataIngresos = DB::connection('sqlsrv_api')->select("
        select 
        m.id
        ,m.descripcion as mes
        ,count(dp.mes_ingreso) as ingreso        
        from mes m
        left join (
            SELECT     
            MONTH(fechaingreso) mes_ingreso            	            
            FROM [DEPOSITO_Papeleta] DP
		INNER JOIN DEPOSITO_listapapeletas  as dpl 
		on dp.id_deposito=dpl.id_deposito

            where YEAR(DP.fechaingreso)='$request->periodo'
            and int_eliminar=1
        ) dp on m.id=mes_ingreso
        group by m.descripcion,m.id
        order by m.id asc
        "
        );

        $dataRetiros = DB::connection('sqlsrv_api')->select("
        select 
        m.id
        ,m.descripcion as mes
        ,sum(case when dp.mes_liberado=m.id then 1 else 0 end) as salida
        from mes m
        left join (
            SELECT         
            MONTH(fechaliberado) mes_liberado    
            FROM [DEPOSITO_Papeleta]
            where YEAR(fechaliberado)='$request->periodo'
            and situacion='ORDEN LIBERADO' 
            and int_eliminar=1
        ) dp on m.id=mes_liberado
        group by m.descripcion,m.id
        order by m.id asc
        "
        );                

        foreach($dataIngresos as $key=> $value){            

            $data[] = ['id'=>$value->id,'mes'=>$value->mes,'ingreso'=>$value->ingreso,'salida'=>$dataRetiros[$key]->salida];
            $total_ingreso +=$value->ingreso;            

            $labels[] = $value->mes;
            $ingresos[] = ($value->ingreso==null)?0:$value->ingreso;            
        }

        foreach($dataRetiros as $value){                        
            $total_salida +=$value->salida;                        
            $salidas[] = ($value->salida==null)?0:$value->salida;
        }

        return response()->json([
            'data'=>$data,
            'total_ingreso'=>$total_ingreso,
            'total_salida'=>$total_salida,
            'labels'=>$labels,
            'ingresos'=>$ingresos,
            'salidas'=>$salidas,
        ],200);
    }    

    public function recaudacionDeposito(Request $request){                

        if($request->mes!='%'){
       
            $cantidad = DB::connection('sqlsrv_api')->select("
            select count(de.id_deposito)  as cantidad                      
            from                              
                deposito_papeleta de
                
            where 
                de.int_eliminar=1                                                              
                and de.situacion='ORDEN LIBERADO'                
                and YEAR(fechaliberado)='$request->periodo' 
                    and MONTH(fechaliberado)='$request->mes'
            "
            );

            $data = DB::connection('sqlsrv_api')->select("
            SELECT		 
            mes      
            ,sum(CASE WHEN CODRUB='K01' then MONRUB else 0 end) as 'gravamen' 
            ,sum(CASE WHEN CODRUB='234' then MONRUB else 0 end) as 'ol'
            ,sum(CASE WHEN CODRUB='391' then MONRUB else 0 end) as 'guardiania' 
            ,sum(CASE WHEN CODRUB='K13' then MONRUB else 0 end) as 'grua' 
            ,SUM(insoluto) as papeleta
            from (
                select par.codigompc as CODRUB                        
                ,sum(ol.monto) as MONRUB 
                ,MONTH(fechaliberado)as mes 
                ,sum(de.insoluto) as insoluto                       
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
                    and de.estado='CANCELADO'                
                    and YEAR(fechaliberado)='$request->periodo' 
                    and MONTH(fechaliberado)='$request->mes'
                GROUP BY par.codigompc,MONTH(fechaliberado)
            ) dp
            group by mes
            "
            );

            $data2 = DB::connection('sqlsrv_api')->select("
            SELECT		 
            mes
            ,tipovehiculo as tipovehiculo_id
            ,CASE tipovehiculo WHEN '001' THEN 'VEH. MENOR'
            WHEN '002' THEN 'VEH. AUTO'
            WHEN '003' THEN 'VEH. MAYOR' END as tipovehiculo
            ,(select count(de.id_deposito)  as cantidad                      
            from                              
                deposito_papeleta de
                
            where 
                de.int_eliminar=1                                                              
                and de.estado='CANCELADO'                
                and YEAR(fechaliberado)='$request->periodo' 
                    and MONTH(fechaliberado)='$request->mes'
                    and tipovehiculo=dp.tipovehiculo) as cantidad
            ,sum(CASE WHEN CODRUB='K01' then MONRUB else 0 end) as 'gravamen' 
            ,sum(CASE WHEN CODRUB='234' then MONRUB else 0 end) as 'ol'
            ,sum(CASE WHEN CODRUB='391' then MONRUB else 0 end) as 'guardiania' 
            ,sum(CASE WHEN CODRUB='K13' then MONRUB else 0 end) as 'grua' 
            ,SUM(insoluto) as papeleta
            from (
                select par.codigompc as CODRUB                        
                ,sum(ol.monto) as MONRUB 
                ,MONTH(fechaliberado)as mes
                ,tipovehiculo     
                ,sum(de.insoluto) as insoluto                                                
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
                    and de.estado='CANCELADO'                
                    and YEAR(fechaliberado)='$request->periodo' 
                    and MONTH(fechaliberado)='$request->mes'
                GROUP BY par.codigompc,MONTH(fechaliberado),tipovehiculo
            ) dp
            group by mes,tipovehiculo
            order by cantidad desc
            "
            );
        }else{
            $cantidad = DB::connection('sqlsrv_api')->select("
            select count(de.id_deposito)  as cantidad                      
            from                              
                deposito_papeleta de
                
            where 
                de.int_eliminar=1                                                              
                and de.situacion='ORDEN LIBERADO'                
                and YEAR(fechaliberado)='$request->periodo'                     
            "
            );

            $data = DB::connection('sqlsrv_api')->select("
            SELECT		 
            mes      
            ,sum(CASE WHEN CODRUB='K01' then MONRUB else 0 end) as 'gravamen' 
            ,sum(CASE WHEN CODRUB='234' then MONRUB else 0 end) as 'ol'
            ,sum(CASE WHEN CODRUB='391' then MONRUB else 0 end) as 'guardiania' 
            ,sum(CASE WHEN CODRUB='K13' then MONRUB else 0 end) as 'grua' 
            ,SUM(insoluto) as papeleta
            from (
                select par.codigompc as CODRUB                        
                ,sum(ol.monto) as MONRUB 
                ,YEAR(fechaliberado) as mes
                ,sum(de.insoluto) as insoluto  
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
                    and de.estado='CANCELADO'                
                    and YEAR(fechaliberado)='$request->periodo'                     
                GROUP BY par.codigompc,YEAR(fechaliberado)
            ) dp
            group by mes
            "
            );

            $data2 = DB::connection('sqlsrv_api')->select("
            SELECT		 
            mes
            ,tipovehiculo as tipovehiculo_id
            ,CASE tipovehiculo WHEN '001' THEN 'VEH. MENOR'
            WHEN '002' THEN 'VEH. AUTO'
            WHEN '003' THEN 'VEH. MAYOR' END as tipovehiculo
            ,(select count(de.id_deposito)  as cantidad                      
            from                              
                deposito_papeleta de                
            where 
                de.int_eliminar=1                                                              
                and de.estado='CANCELADO'                
                and YEAR(fechaliberado)='$request->periodo'                     
                    and tipovehiculo=dp.tipovehiculo) as cantidad
            ,sum(CASE WHEN CODRUB='K01' then MONRUB else 0 end) as 'gravamen' 
            ,sum(CASE WHEN CODRUB='234' then MONRUB else 0 end) as 'ol'
            ,sum(CASE WHEN CODRUB='391' then MONRUB else 0 end) as 'guardiania' 
            ,sum(CASE WHEN CODRUB='K13' then MONRUB else 0 end) as 'grua' 
            ,SUM(insoluto) as papeleta
            from (
                select par.codigompc as CODRUB                        
                ,sum(ol.monto) as MONRUB 
                ,YEAR(fechaliberado) as mes
                ,tipovehiculo     
                ,sum(de.insoluto) as insoluto                                                        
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
                    and de.estado='CANCELADO'                
                    and YEAR(fechaliberado)='$request->periodo'                     
                GROUP BY par.codigompc,YEAR(fechaliberado),tipovehiculo
            ) dp
            group by mes,tipovehiculo
            order by cantidad desc
            "
            );
        }
        //dd($data);

        $recaudacion_ctc = 0;
        $tupa = 0;
        $papeleta = 0;
        $recaudacion_muni = 0;
        $total_por_participacion  = 0;
        $total_mdc = 0;

        if(count($data)>0){
            $data[0]->cantidad = $cantidad[0]->cantidad;
            $recaudacion_ctc = ($data[0]->papeleta * 35)/100;
            $tupa = $data[0]->gravamen+$data[0]->ol+$data[0]->guardiania+$data[0]->grua;
            $papeleta = ($data[0]->papeleta * 65)/100;
            $recaudacion_muni = $papeleta+$tupa;
            $total_por_participacion = round($recaudacion_ctc,2)+round($recaudacion_muni,2);
            $total_mdc = round($recaudacion_muni,2) + round($tupa,2) + round($papeleta,2);
        }             
    
        return response()->json([
            'data'=>$data,
            'data2'=>$data2,
            'recaudacion_ctc'=>number_format(round($recaudacion_ctc,2),2),
            'recaudacion_muni'=>number_format(round($recaudacion_muni,2),2),
            'tupa'=>number_format(round($tupa,2),2),
            'papeleta'=>number_format(round($papeleta,2),2),  
            'total_por_participacion'=>number_format(round($total_por_participacion,2),2),
            'total_mdc'=>number_format(round($total_mdc,2),2),
        ],200);
    }       

    public function recaudacionByPeriodo(Request $request){                
        $labels = [];
        $values = [];
        $data = DB::connection('sqlsrv_api')->select("
        select 
        m.id
        ,m.descripcion as mes
        ,sum(monto) as total
        from mes m
        left join (
        select 
        MONTH(fechaliberado) as mes                 
        ,codigompc
        ,insoluto 
        ,ol.monto              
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
            and de.estado='CANCELADO'                
            and YEAR(fechaliberado)='$request->periodo'         
        ) dp on m.id=dp.mes
        group by m.descripcion,m.id
        order by m.id asc"
        );        

        foreach($data as $value){                        
            $labels[] = $value->mes;
            $values[] = $value->total;
        }

        return response()->json([                    
            'labels'=>$labels,
            'values'=>$values
        ],200);
    }

    public function recaudacionByTipoVehiculo(Request $request){                
       
        if($request->mes!='%'){
            $data = DB::connection('sqlsrv_api')->select("
            select                
        tipovehiculo as tipovehiculo_id
        ,CASE tipovehiculo WHEN '001' THEN 'VEH. MENOR'
        WHEN '002' THEN 'VEH. AUTO'
        WHEN '003' THEN 'VEH. MAYOR' END as tipovehiculo
        ,sum(monto) as tupa      
        ,(select sum(insoluto) from deposito_papeleta where  estado='CANCELADO'  and YEAR(fechaliberado)='$request->periodo' and MONTH(fechaliberado)='$request->mes' and int_eliminar=1 and tipovehiculo=de.tipovehiculo) as papeleta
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
            and de.estado='CANCELADO'                
            and YEAR(fechaliberado)='$request->periodo'                   
            and MONTH(fechaliberado)='$request->mes'
        group by tipovehiculo"
        );   
        }else{
            $data = DB::connection('sqlsrv_api')->select("            
            select                
            tipovehiculo as tipovehiculo_id
            ,CASE tipovehiculo WHEN '001' THEN 'VEH. MENOR'
            WHEN '002' THEN 'VEH. AUTO'
            WHEN '003' THEN 'VEH. MAYOR' END as tipovehiculo
            ,sum(monto) as tupa      
            ,(select sum(insoluto) from deposito_papeleta where  estado='CANCELADO'  and YEAR(fechaliberado)='$request->periodo' and int_eliminar=1 and tipovehiculo=de.tipovehiculo) as papeleta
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
                and de.estado='CANCELADO'                
                and YEAR(fechaliberado)='$request->periodo'                
            group by tipovehiculo"
        ); 
        }             

        $labels = [];
        $values = [];
        $total = 0;

        if(count($data)>0){
            foreach($data as $key => $value){   
                $data[$key]->total = round($value->tupa+$value->papeleta,2);
                $data[$key]->tupa = round($value->tupa,2);
                $data[$key]->papeleta = round($value->papeleta,2);
                $total+=$value->tupa+$value->papeleta;
                $labels[] = $value->tipovehiculo;
                $values[] = round($value->tupa+$value->papeleta,2);
            }

            $total = number_format(round($total,2),2);
        }
        

        return response()->json([
            'data'=>$data,
            'total'=>$total,
            'labels'=>$labels,
            'values'=>$values
        ],200);
    }

    public function fraccionamiento(Request $request){

        $solicitudes = DB::connection('sqlsrv_api')->select("            
        SELECT 
        case d.id 
        when 47 then 'Fraccionamientos aprobados'
        when 51 then 'Fraccionamientos rechazados' 
        when 45 then 'Pendientes por atender'
        when 46 then 'Fraccionamientos perdida'
        end as estado,
        d.id as estado_id,
        (select count(*) from fraccionamiento where nro_expediente is null and estado_id=d.id and estado_id not in (44)) as ordinario,
        (select count(*) from fraccionamiento where nro_expediente is not null and estado_id=d.id and estado_id not in (44)) as coactivo,
        count(*) as total
        FROM  fraccionamiento f
        INNER JOIN detalle d on f.estado_id=d.id
        WHERE f.estado_id not in (44)
        and year(fecha)='$request->periodo'
        group by d.descripcion,d.id
        ");

        $sol_total = 0;
        $sol_coactivo = 0;
        $sol_ordinario = 0;        

        foreach($solicitudes as $key => $solicitud){            
            $sol_total +=$solicitud->total;
            $sol_coactivo +=$solicitud->coactivo;
            $sol_ordinario +=$solicitud->ordinario;
        }             
        
        $sol_data = ['data'=>$solicitudes,'sol_total'=>$sol_total,'sol_coactivo'=>$sol_coactivo,'sol_ordinario'=>$sol_ordinario];

        $fraccionamientos = DB::connection('sqlsrv_api')->select("            
        SELECT 
        case d.id 
        when 46 then 'Resolución perdida'
        when 47 then 'Fraccionamientos activo'
        end as estado,
        d.id as estado_id,
        (select count(*) from fraccionamiento where nro_expediente is null and estado_id=d.id and estado_id in (46,47)) as ordinario,
        (select count(*) from fraccionamiento where nro_expediente is not null and estado_id=d.id and estado_id in (46,47)) as coactivo,
        (select count(*) from fraccionamiento where estado_id=d.id and estado_id in (46,47)) as cantidad,
        sum(MON_TOTAL) as recaudacion
        FROM  fraccionamiento f
        INNER JOIN detalle d on f.estado_id=d.id
        INNER JOIN [servctc-callao4].saitt.sistema.fraccionamiento_cuota sfc on f.id_fraccionamiento=sfc.ID_FRACCIONAMIENTO and sfc.EST_PROCESO='002'
        WHERE f.estado_id in (46,47)
        and year(fecha)='$request->periodo'
        group by d.descripcion,d.id
        ");
                  
        $frac_coactivo = 0;
        $frac_ordinario = 0;
        $frac_cantidad = 0;
        $frac_recaudacion = 0;                

        foreach($fraccionamientos as $key => $fraccionamiento){
        
            $frac_coactivo +=$fraccionamiento->coactivo;
            $frac_ordinario +=$fraccionamiento->ordinario;
            $frac_cantidad +=$fraccionamiento->cantidad;
            $frac_recaudacion +=$fraccionamiento->recaudacion;
        }         

        $frac_recaudacion = number_format($frac_recaudacion,2);

        $frac_data = ['data'=>$fraccionamientos,'frac_coactivo'=>$frac_coactivo,'frac_ordinario'=>$frac_ordinario,'frac_cantidad'=>$frac_cantidad,'frac_recaudacion'=>$frac_recaudacion];

        if($request->ind_coactivo){

            if($request->ind_coactivo==1){
                $pormes = DB::connection('sqlsrv_api')->select("                    
                select 
                m.id
                ,m.descripcion as mes
                ,count(dp.mes_ingreso) as ingreso  
                ,(select count(*) from fraccionamiento where estado_id in (46,47) and month(fecha)=m.id and nro_expediente is not null and year(fecha)='$request->periodo') as atendidos
                ,(select count(*) from fraccionamiento where estado_id in (51) and month(fecha)=m.id and nro_expediente is not null and year(fecha)='$request->periodo') as rechazados
                from mes m
                left join (
                SELECT     
                MONTH(fecha) mes_ingreso	            
                FROM fraccionamiento
                where YEAR(fecha)='$request->periodo'
                and estado_id not in (44)
                and nro_expediente is not null
                and year(fecha)='$request->periodo'
                ) dp on m.id=mes_ingreso
                group by m.descripcion,m.id
                order by m.id asc
                ");
            }else{
                $pormes = DB::connection('sqlsrv_api')->select("                    
                select 
                m.id
                ,m.descripcion as mes
                ,count(dp.mes_ingreso) as ingreso  
                ,(select count(*) from fraccionamiento where estado_id in (46,47) and month(fecha)=m.id and nro_expediente is null and year(fecha)='$request->periodo') as atendidos
                ,(select count(*) from fraccionamiento where estado_id in (51) and month(fecha)=m.id and nro_expediente is null and year(fecha)='$request->periodo') as rechazados
                from mes m
                left join (
                SELECT     
                MONTH(fecha) mes_ingreso	            
                FROM fraccionamiento
                where YEAR(fecha)='$request->periodo'
                and estado_id not in (44)
                and nro_expediente is null
                and year(fecha)='$request->periodo'
                ) dp on m.id=mes_ingreso
                group by m.descripcion,m.id
                order by m.id asc
                ");
            }
        }else{
            $pormes = DB::connection('sqlsrv_api')->select("                    
            select 
            m.id
            ,m.descripcion as mes
            ,count(dp.mes_ingreso) as ingreso  
            ,(select count(*) from fraccionamiento where estado_id in (46,47) and month(fecha)=m.id and YEAR(fecha)='$request->periodo') as atendidos
            ,(select count(*) from fraccionamiento where estado_id in (51) and month(fecha)=m.id and year(fecha)='$request->periodo') as rechazados
            from mes m
            left join (
            SELECT     
            MONTH(fecha) mes_ingreso	            
            FROM fraccionamiento
            where YEAR(fecha)='$request->periodo'
            and estado_id not in (44)
            ) dp on m.id=mes_ingreso
            group by m.descripcion,m.id
            order by m.id asc
            ");
        }        

        $pormes_ingresados= 0;         
        $pormes_atendidos = 0;       
        $pormes_rechazados = 0;

        foreach($pormes as $key => $value){                   
            
            $pormes_ingresados +=$value->ingreso;
            $pormes_atendidos +=$value->atendidos;   
            $pormes_rechazados +=$value->rechazados;

            $labels[] = $value->mes;
            $ingresos[] = $value->ingreso;
            $atendidos[] = $value->atendidos;
            $rechazados[] = $value->rechazados;
        }

        $pormes_data = ['data'=>$pormes,'pormes_ingresados'=>$pormes_ingresados,'pormes_atendidos'=>$pormes_atendidos,'pormes_rechazados'=>$pormes_rechazados];        

        return response()->json([
            'sol_data'=>$sol_data,
            'frac_data'=>$frac_data,
            'pormes_data'=>$pormes_data,
            'labels'=> $labels,
            'ingresos'=> $ingresos,
            'atendidos'=> $atendidos,            
            'rechazados'=> $rechazados,
        ]);

    }

    public function detalleFraccionamiento(Request $request)
    {
        $data = Fraccionamiento::with('estado','fraccionamiento_file')->isActive()->where(function($q)use($request){
            
            $q = $q->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO);

            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            if($request->periodo){
                $q = $q->where(DB::raw('year(fecha)'),$request->periodo);
            } 

            if($request->mes){
                $q = $q->where(DB::raw('month(fecha)'),$request->mes);
            }            

            if($request->indicador!=null){
                if($request->indicador==1){
                    $q = $q->whereNotNull('nro_expediente');
                }
                
                if($request->indicador==2){
                    $q = $q->whereNull('nro_expediente');
                }
                if($request->indicador==3){

                    if($request->ind_coactivo!=null){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO);
                }                
                if($request->indicador==4){
                    if($request->ind_coactivo!=null){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->whereIn('estado_id',[Detalle::ID_FRACCIONAMIENTO_APROBADO,Detalle::ID_FRACCIONAMIENTO_PERDIDA]);
                } 
                if($request->indicador==5){
                    if($request->ind_coactivo!=null){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->whereIn('estado_id',[Detalle::ID_FRACCIONAMIENTO_DESAPROBADO]);
                }                
            }

            return $q;
        })        
        ->orderBy('id','DESC')
        ->get();
        // ->paginate(10);

        return response()->json($data,200);
    }

    public function exportarFraccionamiento(Request $request){

        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '-1');            
        
        return Excel::download(new FraccionamientoExport($request), 'fraccionamientos.xlsx');    
    }
}
