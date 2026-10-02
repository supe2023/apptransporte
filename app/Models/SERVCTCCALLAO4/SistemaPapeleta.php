<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;
use App\Traits\FechaTrait;

class SistemaPapeleta extends Model
{
    use FechaTrait;
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA';

    protected $primaryKey = 'ID_PAPELETA';

    public $timestamps = false;


    public function sistema_autoridad()
    {
        return $this->belongsTo(SistemaAutoridad::class,'COD_AUTORIDAD','CODIGO');
    }

    public function sistema_papeleta_pago()
    {
        return $this->belongsTo(SistemaPapeletaPago::class,'ID_PAPELETA','ID_PAPELETA');
    }


    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function getFecPapeletaFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_PAPELETA)->format('d/m/Y');
    }

    public function getFechaFormateada($value){

        return $this->getFechaDayMonthTextYear($this->FEC_PAPELETA);
    }

    public function getSistemaInfraccionContenidoAttribute(){
        $tip_papeleta = $this->TIP_PAPELETA;
        $cod_infraccion = $this->COD_INFRACCION;
        $periodo = Carbon::parse($this->FEC_PAPELETA)->format('Y');
        $mes = Carbon::parse($this->FEC_PAPELETA)->format('m');

        $concepto = '';

        $result = DB::connection('sqlsrv_saitt')->select("select sistema.fun_ges_infraccion_contenido('$tip_papeleta','$cod_infraccion',$periodo,$mes,'CONCEPTO') as CONCEPTO");

        if($result[0]->CONCEPTO){
            $concepto = $result[0]->CONCEPTO;
        }

        return $concepto;
    }

    public function getSistemaInfraccionContenidoAttributePorcentaje(){
        $tip_papeleta = $this->TIP_PAPELETA;
        $cod_infraccion = $this->COD_INFRACCION;
        $periodo = Carbon::parse($this->FEC_PAPELETA)->format('Y');
        $mes = Carbon::parse($this->FEC_PAPELETA)->format('m');

        $porcentaje = '';

        $result = DB::connection('sqlsrv_saitt')->select("select PORCENTAJE_ACTUAL from SISTEMA.INFRACCION_CONTENIDO WHERE  COD_INFRACCION = '$cod_infraccion' AND ANIO = $periodo AND MES = $mes AND CLASE='PIT'");

        if($result[0]->PORCENTAJE_ACTUAL){
            $porcentaje = $result[0]->PORCENTAJE_ACTUAL * 100;
        }

        return $porcentaje;
    }



    public function getSistemaPapeletaDiasHabiles($fecha){
        $result = DB::connection('sqlsrv_saitt')->select("select dbo.fnc_dias_obtener_diashabiles_v2('$fecha',15) AS FECHA");
        return $result[0]->FECHA;
    }


    public function sistema_papeleta_electronica(){
        return $this->belongsTo(SistemaPapeletaElectronica::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function getAuxiliarCoactivoAttribute(){

        switch(substr($this->NRO_EXPEDIENTE,-2)){
            case 'CO':
                return 'Cinthya Ocampos';
                break;
            case 'JAV':
                return 'Cinthya Ocampos';
                break;
            case 'HV':
                return 'Humberto Villena';
                break;
        }
    }

    public function papeleta_electronica(){
        return $this->belongsTo(SistemaPapeletaElectronica::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function informe_instruccion(){
        return $this->belongsTo(SistemaInformeInstruccion::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function papeleta_propietario(){
        return $this->belongsTo(SistemaPapeletaPropietario::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function propietarios_nulidad() {
        return $this->papeleta_propietario()->where('INT_ELIMINAR','=', 1)->orderBy('ID_PAPELETA_PROPIETARIO','DESC');
    }

    public function notificaciones(){
        return $this->belongsTo(SistemaNotificacionDocumentos::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function notificaciones_papeleta(){
        return $this->notificaciones()->where([
            ['INT_ELIMINAR', '1'],
            ['TIP_NOTIFICACION','001'],
            ['ESTADO','001'],
            ['MOTIVO','008']
        ]);
    }

    public function union_notificacion($idpapeleta){
        $data = SistemaPapeleta::select('*')
        ->join('SISTEMA.NOTIFICACION_DOCUMENTOS','SISTEMA.NOTIFICACION_DOCUMENTOS.ID_PAPELETA','SISTEMA.PAPELETA.ID_PAPELETA')
        ->where('SISTEMA.PAPELETA.ID_PAPELETA',$idpapeleta)
        ->get();
    }

    public function getPagosTotalesbyPapeleta($id_papeleta){
        $result = DB::connection('sqlsrv_saitt')->select("EXEC DBO.SP_APELACIONES_VISUALIZAR_PAGOS $id_papeleta");
        return $result;
    }

}
