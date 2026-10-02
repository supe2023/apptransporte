<?php

namespace App\Http\Controllers\TipoInfraccion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TipoInfraccionController extends Controller
{
    public function index()
    {
        $data = [
            ['id'=>'M01','descripcion'=>'M01'],
            ['id'=>'M02','descripcion'=>'M02'],
            ['id'=>'M03','descripcion'=>'M03'],            
            ['id'=>'M04','descripcion'=>'M04'],  
            ['id'=>'M27','descripcion'=>'M27'], 
            ['id'=>'M33','descripcion'=>'M33'], 
            ['id'=>'M37','descripcion'=>'M37'], 
            ['id'=>'M38','descripcion'=>'M38'], 
            ['id'=>'M39','descripcion'=>'M39'], 
            ['id'=>'M42','descripcion'=>'M42'],
            ['id'=>'G54','descripcion'=>'G54'],
        ];

        return response()->json(['data'=>$data],200);
    }
}
