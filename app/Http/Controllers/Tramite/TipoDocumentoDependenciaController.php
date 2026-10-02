<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteDependencia;
use App\TramiteEmpleado;
use App\TramiteTipoDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TipoDocumentoDependenciaController extends Controller
{
    public function index(Request $request){    
        
        $dependencia = TramiteDependencia::find($request->dependencia_id);

        $data = $dependencia->tipo_documento;

        return response()->json($data);
    }

    public function byMp(Request $request){          
        
        $data = TramiteTipoDocumento::isActive()->where('origen_id',$request->origen_id)->get();

        return response()->json($data);
    }
}
