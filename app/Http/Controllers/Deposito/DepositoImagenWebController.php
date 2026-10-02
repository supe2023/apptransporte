<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoImagen;
use App\Http\Controllers\Controller;
use App\Parametro;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DepositoImagenWebController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {                  
        $parametros = Parametro::where('grupodatos','REQULI')->get();

        $imagenes = DepositoImagen::isActive()->where('iteminternado',$id)
        ->orderBy('itemimagen','DESC')
        ->get();

        return view('depositoImagen.index')->with([
            'imagenes' => $imagenes,
            'parametros' => $parametros,
            'iteminternado' => $id,
        ]);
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
            return back()->withError($e->getMessage())->withInput();
        }

        return redirect()->route('depositoImagenCtc', ['id' =>$model->iteminternado])
                ->with('status','operación realizada con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $depositoImagen = DepositoImagen::find($id);

        return view('depositoImagen.delete',['depositoImagen'=>$depositoImagen]);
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
    
            // if($depositoImagen->nombreimagen){         
            //     Storage::disk('public')->delete('img/depositoImagen/'.$depositoImagen->nombreimagen);
            // }        
            $depositoImagen->int_eliminar = 0;

            $depositoImagen->save();
            
            }
            catch(\Illuminate\Database\QueryException $e){
                return back()
                ->withErrors(["message"=>$e->getMessage()]);
            }
    
            return redirect()->route('depositoImagenCtc', ['id' =>$depositoImagen->iteminternado])
                            ->with('status','operación realizada con éxito');
    }
}
