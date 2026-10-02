<?php

namespace App\Http\Controllers\FraccionamientoManual;
use App\Detalle;
use App\Fraccionamiento;
use App\FraccionamientoDetalle;
use App\FraccionamientoFile;
use App\Http\Controllers\Controller;
use App\Models\SERVCTCCALLAO4\PapeletaFraccionamientoView;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use App\Traits\FraccionamientoTrait;

class FraccionamientoWebController extends Controller
{
    use FraccionamientoTrait;

    public function index(Request $request){

        $data = [];

        if($request->numero && $request->buscarBy){

            $data = PapeletaFraccionamientoView::where(function($q)use($request){

                $fraccionaiento = Fraccionamiento::isActive()->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO)->get()->pluck('id_papeleta');

                //$q->whereNotIn('ID_PAPELETA',$fraccionaiento);

                $q->where('MONTO_INSOLUTO','<>','0.00');

                if($request->numero && $request->buscarBy=='papeleta'){
                    $q->where('NRO_PAPELETA',$request->numero);
                }

                if($request->numero && $request->buscarBy=='placa'){
                    $q->where('PLACA',$request->numero);
                }
            })->get();
        }

        return view('fraccionamientoManual.index',['data'=>$data]);
    }

    //fraccionamiento normal
    public function showFormGenerarSolicitud(Request $request){

        //obtengo las papeleta

        $fraccionamiento = Fraccionamiento::where([
            ['papeleta',$request->id],
            //['estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO]
            ['estado_id',[Detalle::ID_FRACCIONAMIENTO_APROBADO,Detalle::ID_FRACCIONAMIENTO_DESAPROBADO]]
        ])->first();

        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();
        //echo $papeleta;
        //print_r($papeleta);exit();

        if($fraccionamiento){
            return view('fraccionamientoManual.aviso',['mensaje'=>'YA HAY UNA SOLICITUD DE FRACCIONAMIENTO']);
        }

        if($papeleta->AMNISTIA == 1){
            return view('fraccionamientoManual.aviso',['mensaje'=>'LA PAPELETA TIENE DESCUENTOS DE AMNISTÍA']);
        }

        if($papeleta->MONTO_INSOLUTO<176){
            return view('fraccionamientoManual.aviso',['mensaje'=>'EL MONTO DE LA PAPELETA NO PUEDE SER FRACCIONADO']);
        }

        $mensaje = DB::connection('sqlsrv_saitt')->select("
        select
        CASE WHEN pa.TotalPagar < 176
            THEN 'El monto de la papeleta debe ser mayor a S/ 176'
                WHEN pa.TotalPagar > 176  AND isnull ((SELECT        TOP 1 'S'
                FROM sistema.REsolucion_PAPELETA rep INNER JOIN
                sistema.resolucion re ON re.id_Resolucion = rep.id_Resolucion AND re.int_Eliminar = 1 AND re.tip_resolucion in ('001','002','003','009','036','050')
                WHERE  rep.ID_PAPELETA = pa.IdPapeleta AND rep.INT_ELIMINAR = 1), 'N') = 'N'
            then 'S'

        end mensaje

        from PapeletaView pa where pa.NroPapeleta='$request->id'
        ");
        if($mensaje[0]->mensaje == 'S'){
            return view('fraccionamientoManual.aviso',['mensaje'=>'AUN NO CUENTA CON RESOLUCIÓN DE SANCIÓN']);
        }

        //resolución de perdida

        $numeroCuotas_selected = ($request->nro_cuota)?$request->nro_cuota:$this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $numeroCuotas = $this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        $fraccionamiento = $this->calcularFraccionamiento($request->id,$numeroCuotas_selected);

        return view('fraccionamientoManual.form-generar-solicitud',[
            'id' => $papeleta->NRO_PAPELETA,
            'numeroCuotas'=> $numeroCuotas,
            'papeleta' => $papeleta,
            'tipo_personas' => $tipo_personas,
            'fraccionamiento' => $fraccionamiento,
            'numeroCuotas_selected'=>$numeroCuotas_selected
        ]);
    }

    public function store(Request $request){

        $this->validate($request,[
            'dni'=>'required|digits:8',
            'celular'=>'required|digits:9',
            'correo'=>'required|email|confirmed'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
            'correo.confirmed' => 'El correo de confirmación debe ser igual al correo',
        ]);

        try{

            DB::beginTransaction();

            $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

            $data = $this->calcularFraccionamiento($request->id,$request->nro_cuota);

            $model  = new Fraccionamiento;
            $model->fecha =  Carbon::now()->format('Y-m-d H:i:s');
            $model->solicitante = $request->solicitante;
            $model->dni = $request->dni;
            $model->direccion = $request->direccion;
            $model->correo = $request->correo;
            $model->celular = $request->celular;
            $model->int_eliminar = 1;
            $model->estado_id = Detalle::ID_FRACCIONAMIENTO_REGISTRADO;
            $model->tipo_persona_id = $request->tipo_persona_id;
            $model->id_papeleta = $papeleta->ID_PAPELETA;
            $model->papeleta = $papeleta->NRO_PAPELETA;
            $model->placa = $papeleta->PLACA;
            $model->monto_papeleta = $papeleta->MONTO_INSOLUTO;
            // $model->monto_fraccionado = $data[0]['mon_insoluto'];
	        $model->infraccion = $papeleta->COD_INFRACCION;
            $model->fecha_papeleta = $papeleta->FEC_PAPELETA;
            $model->save();

            //obtengo el fraccionamiento
            foreach($data as $key => $value){
                $fraccionamiento_detalle = new FraccionamientoDetalle;
                $fraccionamiento_detalle->id_fraccionamiento = $model->id;
                $fraccionamiento_detalle->nro_cuota = $key+1;
                $fraccionamiento_detalle->mon_insoluto = $value['mon_insoluto'];
                $fraccionamiento_detalle->int_eliminar = 1;
                $fraccionamiento_detalle->amortizacion = $value['amortizacion'];
                $fraccionamiento_detalle->mon_interes = $value['mon_interes'];
                $fraccionamiento_detalle->saldo = $value['saldo'];
                $fraccionamiento_detalle->fec_vencimiento = Carbon::parse($value['fec_vencimiento'])->format('Y-m-d');
                $fraccionamiento_detalle->mon_ga = $value['mon_ga'];
                $fraccionamiento_detalle->mon_factor = $value['mon_factor'];
                $fraccionamiento_detalle->mon_ge = $value['mon_ge'];
                $fraccionamiento_detalle->tamn = $value['tamn'];
                $fraccionamiento_detalle->mon_total = $value['mon_total'];
                $fraccionamiento_detalle->save();
            }

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al registrar fraccionamiento' . $e->getMessage());
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());

        }

        return redirect()->route('show-form-enviar-solicitud-manual', ['id' =>$model->id]);

    }

    public function update(Request $request, $id){

        $this->validate($request,[
            'dni'=>'required|digits:8',
            'celular'=>'required|digits:9',
            'correo'=>'required|email'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
        ]);

        try{

            DB::beginTransaction();

            $model  = Fraccionamiento::find($id);
            $model->fecha =  Carbon::now()->format('Y-m-d H:i:s');
            $model->solicitante = $request->solicitante;
            $model->dni = $request->dni;
            $model->direccion = $request->direccion;
            $model->correo = $request->correo;
            $model->celular = $request->celular;
            $model->int_eliminar = 1;
            $model->tipo_persona_id = $request->tipo_persona_id;

            $model->save();

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al registrar fraccionamiento' . $e->getMessage());
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());

        }

        return redirect()->route('show-form-enviar-solicitud-manual', ['id' =>$model->id]);

    }

    public function showFormEnviarSolicitud($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        return view('fraccionamientoManual.form-enviar-solicitud',[
            'fraccionamiento'=>$fraccionamiento,
            'tipo_personas'=>$tipo_personas,
        ]);
    }

    public function enviarSolicitud(Request $request){

        $this->validate($request,[
            'solicitud' => 'required',
            'dni' => 'required',
        ],[
            'solicitud.required'=>'La Solicitud fraccionamiento es requerido',
            'dni.required'=>'La copia de DNI es requerido',
        ]);

        try{

            $fraccionamiento  = Fraccionamiento::find($request->id_fraccionamiento);


            if ($request->has('solicitud')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('solicitud');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'solicitud.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

            if ($request->has('dni')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('dni');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'copia_dni.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

            if ($request->has('carta_poder')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('carta_poder');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'carta_poder.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

         $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR;
         $fraccionamiento->save();

        }catch(Exception $e){
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());
        }

        return redirect()->route('fraccionamiento-success-manual', ['id' =>$fraccionamiento->id]);
    }

    public function successFraccionamiento($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        return view('fraccionamientoManual.success',[
            'fraccionamiento'=>$fraccionamiento
        ]);
    }
}
