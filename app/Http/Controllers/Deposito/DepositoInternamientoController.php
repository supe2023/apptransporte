<?php

namespace App\Http\Controllers\Deposito;

use App\DepositoInternamiento;
use App\DepositoListaPapeleta;
use App\DepositoPapeleta;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Traits\GlobalTrait;

class DepositoInternamientoController extends Controller
{
    use GlobalTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = DepositoInternamiento::isActive()->with(['deposito_papeleta'])->where(function($q)use($request){

            if($request->placa!=null){
                $q = $q->where('placa','like','%'.$request->placa.'%');
            }
            if($request->papeleta!=null){
                $q = $q->where('papeleta','like','%'.$request->papeleta.'%');
            }
            if($request->nrodeposito!=null){
                $q = $q->where('nrodeposito',$request->nrodeposito);
            }
            if($request->id_deposito!=null){
                $q = $q->where('id_deposito',$request->id_deposito);
            }
            if($request->iteminternado!=null){
                $q = $q->where('iteminternado',$request->iteminternado);
            }

            if($request->dia_desde!=null && $request->dia_hasta!=null){

                $q->whereHas('deposito_papeleta',function($q)use($request){
                    $q = $q->where([
                        ['diasinternado','>=',$request->dia_desde],
                        ['diasinternado','<=',$request->dia_hasta],
                    ]);
                });

            }

            return $q;
        })
        ->orderBy('fechainternado','DESC')
        ->paginate(10);

        return response()->json($data,200);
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
            'fechainternado' => 'required|date',
            'papeleta'=>'numeric|gt:0',
            'correo' => 'email',
            'telefono' => 'between:7,9',
            'nrodeposito' => 'numeric|gt:0'
        ],[
            'fechainternado.date' => 'Debe ingresar una fecha valida',
            'correo.email' => 'Debe ingresar un correo valido',
            'telefono.between' => 'Debe registrar un teléfono o celular valido',
            'nrodeposito.numeric' => 'El campo Nro. deposito debe ser numérico',
            'nrodeposito.gt' => 'El campo Nro. deposito debe ser numérico',
            'papeleta.numeric' => 'El campo papeleta debe ser numérico',
            'papeleta.gt' => 'El campo papeleta debe ser numérico',
        ]);

        $papeleta = substr('0000000000000'.$request->papeleta.$request->tipopapeleta,-10,10);

        $despositoInternado = DepositoInternamiento::where([
            // ['placa',$request->placa],
            ['papeleta',$papeleta],
	    ['int_eliminar',1],
        ])->get();

        if(count($despositoInternado)>0){
            return response()->json(['error'=>['la placa y papeleta ya registradas']],422);
        }

        try{

            // DB::beginTransaction();
            $fecha_formateada = $this->getFormatDateBD($request->fechainternado);

            $model = new DepositoInternamiento;
            $model->nrodeposito = $request->nrodeposito;
            //$model->fechainternado = $request->fechainternado;//Carbon::now()->format('Y-m-d');
            $model->fechainternado = $fecha_formateada;//Carbon::now()->format('Y-m-d');
            $model->papeleta = strtoupper($papeleta);
            $model->placa = strtoupper($request->placa);
            $model->correo = $request->correo;
            $model->telefono = $request->telefono;
            $model->tipopapeleta = $request->tipopapeleta;
            $model->tipovehiculo = $request->tipovehiculo;
            $model->estado = 'INTERNADO';
            $model->usuario = Auth::user()->username;
            $model->servicio_grua = $request->servicio_grua;
            $model->motivoingreso = $request->motivoingreso;
            $model->codigoinfraccion = $request->codigoinfraccion;
            $model->actaentrega = $request->actaentrega;

	    //buscar datos adicionales de la papeleta
            $papeleta = substr('0000000000000'.$request->papeleta,-8,8).$request->tipopapeleta;
            $data = DB::connection('sqlsrv_api')->select("
            Select marca , color,nro_motor from [SERVCTC-CALLAO4].SAITT.SISTEMA.PAPELETA where nro_papeleta = '$papeleta'
            ");

            if(count($data)>0){
                $data = $data[0];
                $model->marca = $data->marca;
                $model->color = $data->color;
                $model->nro_motor = $data->nro_motor;
            }

            $model->save();

            //stores
            //inserrta en DEPOSITO_Papeleta y DEPOSITO_listapapeletas
            DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC sp_deposito_adicionar_nuevoregistro ?',array($model->iteminternado));

            $depositoInternado = DepositoInternamiento::find($model->iteminternado);

            DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC sp_DEPOSITO_Calculo_liquidacion ?',array($depositoInternado->id_deposito));

            // DB::commit();

        }catch(\Exception $e){
            // DB::rollBack();
            \Log::debug('error al registrar internamiento' . $e->getMessage());
            return response()->json(['error'=>[$e->getMessage()]],422);
        }

        return response($model,200);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
	$model = DepositoInternamiento::with('deposito_papeleta')->find($id);

        return response()->json($model,200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'fechainternado' => 'required|date',
            'correo' => 'email',
            'telefono' => 'between:7,9',
            'nrodeposito' => 'numeric|gt:0'
        ],[
            'fechainternado.date' => 'Debe ingresar una fecha valida',
            'correo.email' => 'Debe ingresar un correo valido',
            'telefono.between' => 'Debe registrar un teléfono o celular valido',
            'nrodeposito.numeric' => 'El campo Nro. deposito debe ser numérico',
            'nrodeposito.gt' => 'El campo Nro. deposito debe ser numérico',
        ]);

        $despositoInternado = DepositoInternamiento::where([
            ['placa',$request->placa],
            ['papeleta',$request->papeleta],
            ['iteminternado','<>',$id],
            ['int_eliminar',1],
        ])->get();

        if(count($despositoInternado)>0){
            return response()->json(['error'=>['la placa y papeleta ya registradas']],422);
        }

        $model = DepositoInternamiento::find($id);
        $model->nrodeposito = $request->nrodeposito;
        $model->fechainternado = $request->fechainternado; //Carbon::parse($request->fechainternado)->format('Y-m-d');
        $model->papeleta = strtoupper($request->papeleta);
        $model->placa = strtoupper($request->placa);
        $model->correo = $request->correo;
        $model->telefono = $request->telefono;
        $model->tipopapeleta = $request->tipopapeleta;
        $model->tipovehiculo = $request->tipovehiculo;
        $model->usuario = Auth::user()->username;
        $model->servicio_grua = $request->servicio_grua;
        $model->motivoingreso = $request->motivoingreso;
        $model->codigoinfraccion = $request->codigoinfraccion;
        $model->actaentrega = $request->actaentrega;

	//$model->quien_ordena = $request->quien_ordena;
        $model->horainternado = $request->horainternado;
        $model->color = $request->color;
        $model->marca = $request->marca;
        $model->nro_motor = $request->nro_motor;
        //$model->policia = $request->policia;
        //$model->delegacion = $request->delegacion;
        $model->chofer = $request->chofer;
        $model->chofer_grua = $request->chofer_grua;
        //$model->empresa = $request->empresa;
        $model->observacion = $request->observacion;
        $model->motivo = $request->motivo;
        $model->ind_gasolinero = ($request->ind_gasolinero)?'S':'N';
        $model->ind_petrolero = ($request->ind_petrolero)?'S':'N';
        $model->ind_gas =($request->ind_gas)?'S':'N';
        $model->ind_particular = ($request->ind_particular=='true')?'S':'N';
        $model->ind_servicio_publico = ($request->ind_servicio_publico)?'S':'N';
	    $model->tipopersona = $request->tipopersona;
        $model->save();

        $deposito_papeleta = DepositoPapeleta::find($model->id_deposito);
        $deposito_papeleta->papeleta = $model->papeleta;
        $deposito_papeleta->correo = $model->correo;
	    $deposito_papeleta->dni = $request->deposito_papeleta['dni'];
        $deposito_papeleta->nombre = $request->deposito_papeleta['nombre'];
        $deposito_papeleta->apellidos = $request->deposito_papeleta['apellidos'];
        $deposito_papeleta->save();

        $deposito_lista_papeleta = DepositoListaPapeleta::find($model->id_deposito);
        $deposito_lista_papeleta->nro_papeleta = $model->papeleta;
        $deposito_lista_papeleta->tipopap = $model->tipopapeleta;
        $deposito_lista_papeleta->save();

        //stores
        DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC sp_deposito_adicionar_nuevoregistro ?',array($model->iteminternado));

        return response($model,200);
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

            DB::beginTransaction();

            \Log::debug('inicio eliminar dep_int '.$id);
            $deposito_internamiento = DepositoInternamiento::find($id);
            $deposito_papeleta = $deposito_internamiento->deposito_papeleta;

            if($deposito_papeleta->situacion!='INTERNADO'){
                return response()->json(['error'=>['Solo se pueden eliminar los internamientos en estado INTERNADO']],422);
            }
            //deposito papeleta
            $deposito_papeleta->fecha_eliminado = Carbon::now()->format('Y-m-d');
            $deposito_papeleta->situacion = 'ELIMINADO';
            $deposito_papeleta->int_eliminar = 0;
            $deposito_papeleta->save();
            \Log::debug('eliminando dep_pap '.$deposito_papeleta->id_deposito);

            //deposito internamieto
            $deposito_internamiento->int_eliminar = 0;
            $deposito_internamiento->save();
            \Log::debug('eliminando dep_int '.$id);

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al eliminar el dep_in '.$id.' '. $e->getMessage());
            return response()->json(['error'=>[$e->getMessage()]],422);
        }

        return response()->json($deposito_internamiento,200);
    }

     public function datosByPapeleta(Request $request){

        $status = 0;

        $papeleta = substr('0000000000000'.$request->papeleta,-8,8).$request->tipopapeleta;

        //[SERVCTC-CALLAO4].SAITT.sistema.papeleta
        $data = DB::connection('sqlsrv_api')->select("
        Select cod_infraccion  , placa from [SERVCTC-CALLAO4].SAITT.sistema.papeleta where nro_papeleta = '$papeleta' and int_eliminar=1
        ");

        if(count($data)>1){
            return response()->json(['error'=>['Existen '.count($data).' papeletas resgistradas activas en CONTROL PK por favor verifique']],422);
        }

        if(count($data)>0){
            $status = 1;
            $data = $data[0];
        }

        return response()->json([
            'data'=>$data,
            'status'=>$status,
        ]);

    }
}
