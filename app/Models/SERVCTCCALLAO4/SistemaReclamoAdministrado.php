<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use DB;

class SistemaReclamoAdministrado extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.RECLAMO_ADMINISTRADO';

    protected $primaryKey = 'ID_RECLAMO_ADMINISTRADO';

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function sistema_reclamo()
    {
        return $this->belongsTo(SistemaReclamo::class,'ID_RECLAMO','ID_RECLAMO')->where('INT_ELIMINAR',1);
    }

    public function getTipoDocumentoReclamo($tip_documento){
        $concepto = '';

        $result = DB::connection('sqlsrv_saitt')->select("SELECT SISTEMA.FUN_GES_TIPO_CONTENIDO('003','$tip_documento') as TIPO_DOCUMENTO");

        if($result[0]->TIPO_DOCUMENTO){
            $concepto = $result[0]->TIPO_DOCUMENTO;
        }

        return $concepto;
    }

    public function ubi()
    {
        return $this->belongsTo(SistemaUbigeo::class,'COD_DIST','COD_DISTRITO')
        ->where('INT_ELIMINAR', 1)
        ->where('COD_PROVINCIA','01')
        ->whereIn('COD_DEPARTAMENTO', [14, 24]);
    }

    public function getUbigeoAttribute(){

        $ubigeo = SistemaUbigeo::where([
            ['COD_DEPARTAMENTO',$this->COD_DPTO],
            ['COD_PROVINCIA',$this->COD_PROV],
            ['COD_DISTRITO',$this->COD_DIST],
        ])->first();

        if($ubigeo){
            return $ubigeo->NOM_DEPARTAMENTO.' - '.$ubigeo->NOM_PROVINCIA.' - '.$ubigeo->NOM_DISTRITO;
            //.' - '.$ubigeo->NOM_DEPARTAMENTO;
        }

        return 'S/D';

    }
}
