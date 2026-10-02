<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SistemaReclamo extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.RECLAMO';
    
    protected $primaryKey = 'ID_RECLAMO';    

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function sistema_reclamo_papeleta()
    {
        return $this->hasOne(SistemaReclamoPapeleta::class,'ID_RECLAMO','ID_RECLAMO')->where('INT_ELIMINAR',1);
    }

    public function sistema_reclamo_administrado()
    {
        return $this->hasOne(SistemaReclamoAdministrado::class,'ID_RECLAMO','ID_RECLAMO')->where('INT_ELIMINAR',1);
    }

    public function getFecDocReclamoFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_DOC_RECLAMO)->format('d/m/Y');
    }

    public function getTipoSolicitanteAttribute()
    {
        if($this->TIP_SOLICITANTE=='012'){
            return 'TERCEROS';
        }

        if($this->TIP_SOLICITANTE=='010'){
            return 'PROPIETARIO';
        }
        if($this->TIP_SOLICITANTE=='001'){
            return 'NINGUNO';
        }

        if($this->TIP_SOLICITANTE=='002'){
            return 'CONDUCTOR';
        }

        if($this->TIP_SOLICITANTE=='008'){
            return 'OTROS';
        }

        if($this->TIP_SOLICITANTE=='014'){
            return 'BANCO - INSTITUCION FINANCIERA';
        }
    }

    public function getUbigeoRepresentanteAttribute(){
        
        $ubigeo = SistemaUbigeo::where([
            ['COD_DEPARTAMENTO',$this->COD_DPTO_REPRESENTANTE],
            ['COD_PROVINCIA',$this->COD_PROV_REPRESENTANTE],
            ['COD_DISTRITO',$this->COD_DIST_REPRESENTANTE],
        ])->first();            

        if($ubigeo){
            return $ubigeo->NOM_DISTRITO.' - '.$ubigeo->NOM_PROVINCIA;
            //.' - '.$ubigeo->NOM_DEPARTAMENTO;
        }
        
        return 'S/D';
        
    }
}
