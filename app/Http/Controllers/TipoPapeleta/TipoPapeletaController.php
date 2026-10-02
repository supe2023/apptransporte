<?php

namespace App\Http\Controllers\TipoPapeleta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TipoPapeletaController extends Controller
{
    public function index()
    {
        $data = [
            ['id'=>'A','descripcion'=>'A'],
            ['id'=>'VM','descripcion'=>'VM'],
            ['id'=>'AC','descripcion'=>'AC'],
            ['id'=>'P','descripcion'=>'P'],
            ['id'=>'RAS','descripcion'=>'RAS'],
            ['id'=>'D','descripcion'=>'D'],
        ];

        return response()->json(['data'=>$data],200);
    }
}
