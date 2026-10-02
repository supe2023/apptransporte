<?php

namespace App\Http\Controllers\Nulidad;

use App\ApelacionDependencia;
use App\ApelacionDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\ApelacionRemito;
use App\ApelacionTipoDocumento;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\RemitonulTrait;
use App\NulidadRemito;
use App\NulidadDestino;
use App\NulidadProceso;
use DB;

class NulidadDestinoController extends Controller
{    
    use RemitonulTrait;
    public function index(Request $request){

        $rowsPerPage = ($request->per_page);

        $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();

        $data = NulidadRemito::isActive()->with('empleado_emisor','tipo_documento','destino.dependencia','estado','nulidad_proceso','nulidad_proceso_papeleta','destino.empleado_destino')
        ->where(function($q)use($request,$dependencia){

            $q = $q->where('dependencia_id',$dependencia->id);

            if($request->estado_id!=null){

                $q = $q->where('estado_id',$request->estado_id);
            }



            if($request->papeleta){

                $q->whereHas('nulidad_proceso_papeleta',function($q)use($request){

                    $q->where('papeleta','like','%'.$request->papeleta.'%');                        
                });
            }

            return $q;
        })
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);


       /*  $data = NulidadRemito::with('empleado_emisor','tipo_documento','destino.dependencia','destino.estado','nulidad_proceso','nulidad_proceso_papeleta','destino.empleado_destino')
         ->where(function($q)use($request,$dependencia){

            $q = $q->where('dependencia_id',$dependencia->id);

            if($request->estado_id!=null){

                $q = $q->where('estado_id',$request->estado_id);
            }


            if($request->papeleta){

                $q->whereHas('reclamo_procesado',function($q)use($request){

                    $q->where('papeleta','like','%'.$request->papeleta.'%');                        
                });
            }

            return $q;
        })
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);
*/

      /*
        ->where(function($q)use($request, $dependencia ){
       $q = $q->where('dependencia_id',$dependencia->id);

  



            if($request->papeleta){

                $q->whereHas('nulidad_proceso_papeleta',function($q)use($request){

                    $q->where('papeleta','like','%'.$request->papeleta.'%');                        
                });
            }
            
            return $q;
        })



        ->whereHas('destinos',function($q)use($request,$dependencia){

          //  $q->where('dependencia_id',$dependencia->id);

         //   if($request->estado_id){
            //   $q->where('estado_id',$request->estado_id);
          //}            
        })
      ->whereNotIn('estado_id',[ApelacionEstado::ID_REMITO_ESTADOS_ELABORACION])
      
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);
        */

        return response()->json($data);
    }

    public function store(Request $request){
        
        $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();              

        $nulidad_remito = NulidadRemito::where([['numero_emision',$request->numero_emision]])->first();

        $nulidad_procesado = NulidadProceso::where([
            ['papeleta',$request->papeleta],            
            ['finalizado','0']         
        ])->first();

        if(!$nulidad_procesado ){            
            return response()->json(['error'=>['No existe registro de nulidad '.$nulidad_remito->numero_emision.'']],422);
        }

        $año=  date('Y');
        $dependencia_id =$request->dependencia_id;   
        $empleado_destino= $this->getEmpleadoIdByDependencia($dependencia_id);
        $tipo_plantilla=$request->tipo;
        $numero_emision=$request->numero_emision;
        $request->numero_doc;
        if($request->numero_doc!='')
        {
                if($request->tipo_documento_id==ApelacionTipoDocumento::ID_INFORME){

                    $remito = ApelacionRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
        
                    $nulidad = NulidadRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
            
                    if(($remito) || ($nulidad)){            
                        return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
                    }
                }
        }


       // print_r('laura'.$request->numero_emision);
       $firma_id= $dependencia->firma_id; 
        $remito = DB::connection('sqlsrv_api')->select("exec [DBO].[SP_enviar_NULIDAD] '$numero_emision','$dependencia->id','$dependencia->empleado_id',
       '$dependencia_id' ,'$empleado_destino','$request->asunto','$request->tipo_documento_id','$dependencia->sigla','$request->observacion','$tipo_plantilla','$request->autoridad','$request->numero_doc','$firma_id','$request->fecha','$request->estado_id'");
        return response()->json( $remito );


       
    }

    public function enviar(Request $request){
        
        $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();              

        $nulidad_remito = NulidadRemito::where([['numero_emision',$request->numero_emision]])->first();

        $nulidad_procesado = NulidadProceso::where([
            ['papeleta',$request->papeleta],            
            ['finalizado','0']         
        ])->first();

        if(!$nulidad_procesado ){            
            return response()->json(['error'=>['No existe registro de nulidad '.$nulidad_remito->numero_emision.'']],422);
        }

        $año=  date('Y');
        $dependencia_id =$request->dependencia_id;   
        $empleado_destino= $this->getEmpleadoIdByDependencia($dependencia_id);
        $tipo_plantilla=$request->tipo;
        $numero_emision=$request->numero_emision;
        $request->numero_doc;
        if($request->numero_doc!='')
        {
                if($request->tipo_documento_id==ApelacionTipoDocumento::ID_INFORME){

                    $remito = ApelacionRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
        
                    $nulidad = NulidadRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
            
                    if(($remito) || ($nulidad)){            
                        return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
                    }
                }
        }


       // print_r('laura'.$request->numero_emision);
       $firma_id= $dependencia->firma_id; 
        $remito = DB::connection('sqlsrv_api')->select("exec [DBO].[SP_enviar_NULIDAD] '$numero_emision','$dependencia->id','$dependencia->empleado_id',
       '$dependencia_id' ,'$empleado_destino','$request->asunto','$request->tipo_documento_id','$dependencia->sigla','$request->observacion','$tipo_plantilla','$request->autoridad','$request->numero_doc','$firma_id'");
        return response()->json( $remito );


       
    }


    public function edit($id){

        $model = NulidadRemito::with('destino','nulidad_proceso_papeleta','tipo_documento')->find($id);
        return response()->json($model);
    }  

}
