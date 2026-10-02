<?php

namespace App\Http\Controllers\Tramite;

use App\TramiteDestino;
use App\TramiteEmpleado;
use App\TramiteEstado;
use App\TramiteRemito;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DestinoController extends Controller
{    
    public function index(Request $request){

        $rowsPerPage = ($request->per_page);      

        $data = TramiteRemito::isActive()
        ->with('empleado_emisor','tipo_documento','destino.dependencia','destino.estado','remito_inicial.tipo_documento','destino.prioridad','remitente')
        ->where(function($q)use($request){

            if($request->numero_doc){

                $q = $q->where('numero_doc','like','%'.$request->numero_doc.'%');
            }

            if($request->asunto){

                $q = $q->where('asunto','like','%'.$request->asunto.'%');
            }    
            
            if($request->numero_doc_inicial){

                $q->whereHas('remito_inicial',function($q)use($request){

                    $q->where('numero_doc','like','%'.$request->numero_doc_inicial.'%');                        
                });
            }
        })
        ->whereHas('destinos',function($q)use($request){

            $q->where('dependencia_id',$request->dependencia_id);

            if(isset($request->estado_id)){
                $q->where('estado_id',$request->estado_id);
            }
            
            if(isset($request->prioridad_id)){
                $q->where('prioridad_id',$request->prioridad_id);
            }
        })
        ->whereNotIn('estado_id',[TramiteEstado::ID_REMITO_ESTADOS_ELABORACION])
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);

        return response()->json($data);
    }

    public function recepcionar(Request $request){

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();

        TramiteDestino::where([
            ['numero_emision',$request->numero_emision],
            ['dependencia_id',$empleado->dependencia_id],
        ])->update([
            'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_RECIBIDO,
            'empleado_rec_id' =>  $empleado->id,
            'fecha_recepcion' => date('d-m-Y H:i'),
        ]);                                                      

        $remito  = TramiteRemito::find($request->numero_emision);
        $remito->estado_id = TramiteEstado::ID_REMITO_ESTADO_RECIBIDO;
        $remito->save();

        return response()->json($remito);
    }

    public function anular(Request $request){
        
        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();
        
        TramiteDestino::where([
            ['numero_emision',$request->numero_emision],
            ['dependencia_id',$empleado->dependencia_id],
        ])->update([
            'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_NO_LEIDO,
            'empleado_rec_id' => NULL,
            'fecha_recepcion' => NULL,
            'empleado_mod_id' => $empleado->id,
            'fecha_archivamiento' => NULL,
        ]);            

        $remito  = TramiteRemito::find($request->numero_emision);
        $remito->estado_id = TramiteEstado::ID_REMITO_ESTADO_EMITIDO;
        $remito->save();

        return response()->json($remito);
    }

    public function archivar(Request $request){

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();
              
        TramiteDestino::where([
            ['numero_emision',$request->numero_emision],
            ['dependencia_id',$empleado->dependencia_id],
        ])->update([
            'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_ARCHIVADO,
            'empleado_mod_id' => $empleado->id,           
            'fecha_archivamiento' => date('d-m-Y H:i'),
        ]); 
        
        return response()->json('ok');        
    }    
}
