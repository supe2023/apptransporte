<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;
use App\Traits\FechaTrait;

class SistemaPapeletaPropietario extends Model
{
    use FechaTrait;
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA_PROPIETARIO';
    
    protected $primaryKey = 'ID_PAPELETA_PROPIETARIO';    

    public $timestamps = false;


    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }
    

    public function sistema_papeleta_electronica(){
        return $this->belongsTo(SistemaPapeletaElectronica::class,'ID_PAPELETA','ID_PAPELETA');
    }

    public function getUbigeoAttribute(){
        
        $ubigeo = SistemaUbigeo::where([
            ['COD_DEPARTAMENTO',$this->COD_DPTO],
            ['COD_PROVINCIA',$this->COD_PROV],
            ['COD_DISTRITO',$this->COD_DIST],
        ])->first();            

        if($ubigeo){
            return $ubigeo->NOM_PROVINCIA.' - '.$ubigeo->NOM_DISTRITO;
        }
        
        return 'S/D';
        
    }


}
