<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoInternamiento;
use App\DepositoInternamientoInventario;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepositoInternamientoInventarioController extends Controller
{
    public function index(Request $request){

        $inventario = DepositoInternamiento::find($request->iteminternado)->inventario()->get();   

        return response()->json($inventario,200);
    }

    public function store(Request $request){

        $this->validate($request,[
            'iteminternado' => 'required',
            'inventario_id' => 'required',
            'cantidad' => 'required',
            'estado' => 'required'
        ]);                            
                      
        try{                                                                                            

            $model = new DepositoInternamientoInventario;                           
            $model->iteminternado = $request->iteminternado;
            $model->inventario_id = $request->inventario_id;
            $model->cantidad =  $request->cantidad;
            $model->estado =  $request->estado;                       
            $model->int_eliminar =  1;  
            $model->save();                                                              

        }catch(\Exception $e){            
            \Log::warning($e->getMessage());            
            return response()->json(['errors'=>['error'=>['Algo salió mal. Inténtalo de nuevo más tarde.']]],422);
        }               
    
        return response()->json($model,200);
    }    

    public function destroy($id)
    {        
        $model = DepositoInternamientoInventario::find($id);

        $model->int_eliminar = 0;

        $model->save();

        return response()->json($model,200);
    }
}
