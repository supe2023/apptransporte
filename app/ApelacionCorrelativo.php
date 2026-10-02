<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ApelacionCorrelativo extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'apelacion_correlativo';       

    public $timestamps = false;

    public $keyType = 'string';   

    public $appends = ['is_disponible'];
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function subTipoDocumento()
    {
        return $this->belongsTo(ApelacionSubTipoDocumento::class,'sub_tipo_documento_id','id');
    }

    public function getFechaAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }

    public function getIsDisponibleAttribute(){
        
        $is_disponible = false;

        $remito = ApelacionRemito::where([
            ['tipo_documento_id',ApelacionTipoDocumento::ID_RESOLUCION],
            ['dependencia_id','00001'],
            ['numero_doc',$this->numero_doc],
        ])            
        ->first();

        if(!$remito){
            $is_disponible = true;
        }

        return $is_disponible;
    }
}
