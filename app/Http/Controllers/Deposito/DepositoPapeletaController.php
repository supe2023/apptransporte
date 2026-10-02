<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoPapeleta;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepositoPapeletaController extends Controller
{
    public function index(Request $request){
        
        $data = DepositoPapeleta::with('deposito_internamiento')->isActive()->where(function($q)use($request){

            if($request->placa!=null){
                $q = $q->where('placa','like','%'.$request->placa.'%');
            }
            if($request->papeleta!=null){
                $q = $q->where('papeleta','like','%'.$request->papeleta.'%');
            }
            if($request->dni!=null){
                $q = $q->where('dni','like','%'.$request->dni.'%');
            }
            if($request->nombre!=null){
                $q = $q->where('nombre','like','%'.$request->nombre.'%');
            }
            if($request->estado!=null){
                if($request->estado=='LIBERADO'){
                    $q = $q->where('Estado','=','CANCELADO');
                }

                if($request->estado=='INTERNADO'){
                    $q = $q->whereIn('Estado',['PENDIENTE','INTERNADO']);
                }                
            }
            if($request->situacion!=null){
                $q = $q->where('situacion','like','%'.$request->situacion.'%');
            }
            if($request->id_deposito!=null){
                $q = $q->where('id_deposito',$request->id_deposito);
            }
            if($request->iteminternado!=null){
                $q = $q->where('iteminternado',$request->iteminternado);
            }
	    if($request->nro_ordenlibertad!=null){
                $q = $q->where('nro_ordenlibertad',$request->nro_ordenlibertad);
            }

            return $q;
        })        
        ->orderBy('id_deposito','DESC')
        ->paginate(10);

        return response()->json($data,200);
    }

    public function edit($id){
        
        $deposito_papeleta = DepositoPapeleta::with(['orden_liberacion'=>function($query){
            $query->haveMonto()->with('parametro');
        }])->find($id);

        return response()->json($deposito_papeleta);
    }
}
