<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteDependencia;
use Illuminate\Http\Request;
use DB;

class DependenciaController extends Controller
{
    public function index(Request $request){

        // $data = TramiteDependencia::isActive()
        // ->orderBy('orden','ASC')
        // ->get();

        $codigo_padre = null;

        if($request->dependencia_id){
            $dependencia = TramiteDependencia::find($request->dependencia_id);
            $codigo_padre = $dependencia->codigo_padre;
        }
            
        if(!$codigo_padre){
            $data = DB::connection('sqlsrv_api')->select("
            SELECT td.id as id,td.descripcion +' - '+te.apellido_paterno  as descripcion
            FROM  tramite_dependencia td
            LEFT JOIN tramite_empleado te ON td.empleado_id = te.id        
            ORDER BY orden ASC
            ");
        }else{
            $data = DB::connection('sqlsrv_api')->select("
            SELECT td.id as id,td.descripcion +' - '+te.apellido_paterno  as descripcion
            FROM  tramite_dependencia td
            LEFT JOIN tramite_empleado te ON td.empleado_id = te.id  
            WHERE td.id = '$dependencia->codigo_padre'      
            ORDER BY orden ASC
            ");
        }
    
        return response()->json($data);
    }

    public function byMpMpc(Request $request){
       
        $data = DB::connection('sqlsrv_api')->select("
        SELECT td.id as id,td.descripcion +' - '+te.apellido_paterno  as descripcion
        FROM  tramite_dependencia td
        LEFT JOIN tramite_empleado te ON td.empleado_id = te.id
        WHERE td.ind_mp_mpc=1
        ORDER BY orden ASC
        ");

        return response()->json($data);
    }

    public function byMpDes(Request $request){
       
        $data = DB::connection('sqlsrv_api')->select("
        SELECT td.id as id,td.descripcion +' - '+te.apellido_paterno  as descripcion
        FROM  tramite_dependencia td
        LEFT JOIN tramite_empleado te ON td.empleado_id = te.id
        WHERE td.ind_mp_des=1
        ORDER BY orden ASC
        ");        

        return response()->json($data);
    }
}
