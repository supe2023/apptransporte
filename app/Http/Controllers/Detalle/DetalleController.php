<?php

namespace App\Http\Controllers\Detalle;

use App\Detalle;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DetalleController extends Controller
{
    public function inventario(Request $request){

        $data = Detalle::where('maestro_id',$request->maestro_id)->get();

        return response()->json(['data'=>$data],200);
    }
}
