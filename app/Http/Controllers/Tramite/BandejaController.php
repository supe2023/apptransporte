<?php

namespace App\Http\Controllers\Tramite;

use App\ApelacionEmpleado;
use App\Http\Controllers\Controller;
use App\TramiteDependencia;
use App\TramiteEmpleado;
use App\TramiteGrupoDocumento;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;

class BandejaController extends Controller
{
    public function index(){        

        $user = auth()->user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();            

        $data = $empleado->bandeja;        

        return response()->json($data);
    }   

    public function resumen(){

        $data = [];

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();

        $grupo_documento_id = TramiteGrupoDocumento::ID_MP;

        if($empleado->dependencia_id=='00012'){ //MESA DE PARTES
        //     $data = DB::connection('sqlsrv_api')->select("SELECT a.gerencia
        //     ,sum(a.no_leido_des) as no_leido_des
        //     ,sum(a.recibido_des) as recibido_des
        //     ,sum(a.atendido_des) as atendido_des
        //     ,sum(a.archivado_des) as archivado_des
        //     ,sum(a.emitido_rem) as emitido_rem
        //     ,sum(a.recibido_rem) as recibido_rem
        //     FROM (
        //     SELECT 
        //     td.descripcion as gerencia
        //     ,CASE WHEN e.id=0 THEN COUNT(e.id) ELSE 0 END AS no_leido_des
        //     ,CASE WHEN e.id=1 THEN COUNT(e.id) ELSE 0 END AS recibido_des
        //     ,CASE WHEN e.id=2 THEN COUNT(e.id) ELSE 0 END AS atendido_des
        //     ,CASE WHEN e.id=3 THEN COUNT(e.id) ELSE 0 END AS archivado_des
        //     ,'' as emitido_rem
        //     ,'' as recibido_rem
        //     FROM tramite_remito r
        //     INNER JOIN tramite_destino d ON r.numero_emision = d.numero_emision
        //     INNER JOIN tramite_dependencia td ON d.dependencia_id = td.id 
        //     INNER JOIN tramite_estado e on d.estado_id=e.id            
        //     WHERE e.tabla='DESTINO' and r.estado_id <> 5 AND r.grupo_documento_id ='$grupo_documento_id'
        //     GROUP BY d.estado_id,e.id,td.descripcion
        //     union
        //     SELECT 
        //     td.descripcion as gerencia
        //     ,'' as no_leido_des
        //     ,'' as recibido_des
        //     ,'' as atendido_des
        //     ,'' as archivado_des
        //     ,CASE WHEN e.id=0 THEN COUNT(e.id) ELSE 0 END AS emitido_rem
        //     ,CASE WHEN e.id=2 THEN COUNT(e.id) ELSE 0 END AS recibido_rem
        //     FROM tramite_remito r
        //     INNER JOIN tramite_dependencia td ON r.dependencia_id = td.id 
        //     INNER JOIN tramite_estado e on r.estado_id=e.id            
        //     WHERE e.tabla='REMITO' and r.estado_id <> 5 AND r.grupo_documento_id ='$grupo_documento_id'
        //     GROUP BY r.estado_id,e.id,td.descripcion
        //     ) a
        //     GROUP BY gerencia
        // ");
        }else{
            $data = DB::connection('sqlsrv_api')->select("SELECT a.gerencia
            -- ,sum(a.no_leido_des) as no_leido_des
            ,sum(a.recibido_des) as recibido_des
            ,sum(a.atendido_des) as atendido_des
            -- ,sum(a.archivado_des) as archivado_des
            -- ,sum(a.emitido_rem) as emitido_rem
            -- ,sum(a.recibido_rem) as recibido_rem
            FROM (
            SELECT 
            td.descripcion as gerencia
            --,CASE WHEN e.id=0 THEN COUNT(e.id) ELSE 0 END AS no_leido_des
            ,CASE WHEN e.id=1 THEN COUNT(e.id) ELSE 0 END AS recibido_des
            --,CASE WHEN e.id=2 THEN COUNT(e.id) ELSE 0 END AS atendido_des
            ,CASE WHEN e.id=2 or e.id=3 or e.id=4 THEN COUNT(e.id) ELSE 0 END AS atendido_des            
            --,'' as emitido_rem
            --,'' as recibido_rem
            FROM tramite_remito r
            INNER JOIN tramite_destino d ON r.numero_emision = d.numero_emision
            INNER JOIN tramite_dependencia td ON d.dependencia_id = td.id 
            INNER JOIN tramite_estado e on d.estado_id=e.id
            INNER JOIN tramite_empleado_dependencia ed on td.id = ed.dependencia_id
            WHERE e.tabla='DESTINO' and r.estado_id <> 5 and ed.empleado_id = '$empleado->id'
            GROUP BY d.estado_id,e.id,td.descripcion
            /*union
            SELECT 
            td.descripcion as gerencia
            ,'' as no_leido_des
            ,'' as recibido_des
            ,'' as atendido_des
            ,'' as archivado_des
            ,CASE WHEN e.id=0 THEN COUNT(e.id) ELSE 0 END AS emitido_rem
            ,CASE WHEN e.id=2 THEN COUNT(e.id) ELSE 0 END AS recibido_rem
            FROM tramite_remito r
            INNER JOIN tramite_dependencia td ON r.dependencia_id = td.id 
            INNER JOIN tramite_estado e on r.estado_id=e.id
            INNER JOIN tramite_empleado_dependencia ed on td.id = ed.dependencia_id
            WHERE e.tabla='REMITO' and r.estado_id <> 5 and ed.empleado_id = '$empleado->id'
            GROUP BY r.estado_id,e.id,td.descripcion*/
            ) a
            GROUP BY gerencia
            ");
        }        

        return response()->json($data);
    }
}
