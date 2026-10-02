<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoImagen;
use App\DepositoPapeleta;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DepositoImagenController extends Controller
{
    public function index(Request $request){            
        
        $deposito_papeleta = DepositoPapeleta::where('iteminternado',$request->iteminternado)->first();
            
        $imagenes = DepositoImagen::with('parametro')->isActive()->where(function($q)use($request,$deposito_papeleta){

            $q = $q->where('iteminternado',$request->iteminternado);

            if($deposito_papeleta){
                $q = $q->orWhere('id_deposito',$deposito_papeleta->id_deposito);
            }
            return $q;
        })        
        ->orderBy('itemimagen','DESC')
        ->get();
               
        return response()->json($imagenes,200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {	
        $this->validate($request,[            
            'iteminternado' => 'required',
            'cod_orden' => 'required',            
            'imagen' => 'required', 
        ],[
            'cod_orden.required'=>'El campo tipo es requerido',
            'imagen.required'=>'El campo imagen es requerido',            
        ]);

        $imagen = DepositoImagen::where([
            ['iteminternado',$request->iteminternado],
            ['cod_orden',$request->cod_orden],
            ['int_eliminar',1],
        ])->get();

        if(count($imagen)>0){
            return response()->json(['error'=>['El tipo de imagen ya se encuentra registrado']],422);
        }
        
        try{
        
            $model = new DepositoImagen;            
        
            $model->iteminternado = $request->iteminternado;
            $model->cod_orden = $request->cod_orden;
            $model->int_eliminar = 1;                                                 
            $model->save();

            if ($request->has('imagen')) {

                $folder = 'img/depositoImagen';               
                
                $image = $request->file('imagen');

                $codigo = '00000000' . $model->itemimagen;                

                $name = 'IMG'.substr($codigo, -8, 8).'.JPG';                        
                                                                    
                $file = $image->storeAs($folder, $name, 'public');

                $model->nombreimagen = $name;
                
                $model->save();
            
            }

        }catch(Exception $e){
            return response()->json(['error'=>[$e->getMessage()]],422);
        }

        return response()->json($model,200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{
        
            $depositoImagen = DepositoImagen::find($id);
                     
            $depositoImagen->int_eliminar = 0;

            $depositoImagen->save();

            if($depositoImagen->nombreimagen){         
                Storage::disk('public')->delete('img/depositoImagen/'.$depositoImagen->nombreimagen);
            }
            
        }
        catch(\Illuminate\Database\QueryException $e){

            return response()->json(['error'=>[$e->getMessage()]],422);
        }
    
        return response()->json($depositoImagen,200);
    }

}
