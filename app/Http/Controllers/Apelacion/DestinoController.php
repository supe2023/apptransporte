<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionDependencia;
use App\ApelacionDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\ApelacionRemito;
use App\ApelacionReclamoProcesado;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;

class DestinoController extends Controller
{
    public function index(Request $request){


        $rowsPerPage = ($request->per_page);

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        $data = ApelacionRemito::IsActive()
        ->with('empleado_emisor', 'tipo_documento', 'destino.dependencia', 'destino.estado', 'reclamo_procesado')
        ->where(function ($q) use ($request) {
            if ($request->periodo) {
                $q->where('periodo', $request->periodo);
            }

            if ($request->nro_reclamo) {
                $q->whereHas('reclamo_procesado', function ($q) use ($request) {
                    $q->where('nro_reclamo', 'like', '%' . $request->nro_reclamo . '%');
                });
            }

            if ($request->papeleta) {
                $q->whereHas('reclamo_procesado', function ($q) use ($request) {
                    $q->where('papeleta', 'like', '%' . $request->papeleta . '%');
                });
            }

            return $q;
        })
        ->whereHas('destinos', function ($q) use ($request, $dependencia) {
            $dependencias = ['00002', '00007', '00010','00013','00015'];
            $dependencias2 = ['00001', '00005','00006', '00008', '00009', '00011','00012','00014','00016'];

            if (in_array($dependencia->id, $dependencias)) {
                $q->whereIn('dependencia_id', $dependencias);
            } elseif (in_array($dependencia->id, $dependencias2)) {
                $q->whereIn('dependencia_id', $dependencias2);
            } else {
                $q->where('dependencia_id', $dependencia->id);
            }

            if ($request->estado_id) {
                $q->where('estado_id', $request->estado_id);
            }
        })
        ->whereNotIn('estado_id', [ApelacionEstado::ID_REMITO_ESTADOS_ELABORACION])
        ->orderBy('numero_emision', 'DESC')
        ->paginate($rowsPerPage);

        return response()->json($data);
    }

    public function store(Request $request){


    }

    public function recepcionar(Request $request){

        // $user = Auth::user();

        // $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();

        // $model = ApelacionDestino::find($request->numero_emision);
        // $model->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_RECIBIDO;
        // $model->empleado_rec_id = $dependencia->empleado_id;
        // $model->fecha_recepcion = date('d-m-Y');
        // $model->save();

        // $remito  = $model->remito;
        // $remito->estado_id = ApelacionEstado::ID_REMITO_ESTADO_RECIBIDO;
        // $remito->save();
    }

    public function archivar(Request $request){

        // $user = Auth::user();

        // $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();

        // $model = ApelacionDestino::find($id);
        // $model->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_ARCHIVADO;
        // $model->empleado_rec_id = $dependencia->empleado_id;
        // $model->fecha_archivamiento = date('d-m-Y');
        // $model->save();
    }

    public function destroy($id){

        // $model = ApelacionDestino::find($id);
        // $model->delete();
        // return response()->json($model);
    }
}
