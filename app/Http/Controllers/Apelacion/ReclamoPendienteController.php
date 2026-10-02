<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionReclamoProcesado;
use App\Http\Controllers\Controller;
use App\Models\SERVCTCCALLAO4\ReclamoPendienteView;
use Illuminate\Http\Request;

class ReclamoPendienteController extends Controller
{
    public function index(Request $request){

        $rowsPerPage = ($request->per_page);

        $data = ReclamoPendienteView::where(function($q)use($request){            

            // $q = $q->whereYear('fecha',date('Y'));

            $q = $q->where('area_atencion','001');

            /* if($request->nro_reclamo){
                $q = $q->where('nro_reclamo','like','%'.$request->nro_reclamo.'%');
            }

            if($request->papeleta){
                $q = $q->where('papeleta','like','%'.$request->papeleta.'%');
            } */


            if($request->nro_reclamo){
                $q = $q->where('nro_reclamo',trim($request->nro_reclamo));
            }

            if($request->papeleta){
                $q = $q->where('papeleta',trim($request->papeleta));
            }

            /* if($request->estado){

                if($request->estado=='PEN'){

                    $data = ApelacionReclamoProcesado::get()->pluck('id_reclamo_papeleta');

                    $q = $q->whereNotIn('id_reclamo_papeleta',$data);
                }

                if($request->estado=='PRO'){

                    $data = ApelacionReclamoProcesado::get()->pluck('id_reclamo_papeleta');

                    $q = $q->whereIn('id_reclamo_papeleta',$data);
                }
            } */

        })
        ->orderBy('id_reclamo_papeleta','DESC')
        ->paginate($rowsPerPage);

        return response()->json($data);
    }
}
