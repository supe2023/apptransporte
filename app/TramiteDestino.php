<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use stdClass;

class TramiteDestino extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_destino';   
    
    protected $primaryKey = 'numero_emision';

    public $timestamps = false;

    public $keyType = 'string';

    public $incrementing = false;

    protected $casts = [
        'prioridad_id' => 'integer',
        'indicacion_id'=> 'integer'     
    ];

    public $appends = ['can'];
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado_destino()
    {
        return $this->belongsTo(TramiteEmpleado::class,'empleado_des_id','id');
    }

    public function dependencia()
    {
        return $this->belongsTo(TramiteDependencia::class);
    }

    public function estado()
    {
        return $this->belongsTo(TramiteEstado::class)->where('tabla','DESTINO');
    }

    public function motivo()
    {
        return $this->belongsTo(TramiteMotivo::class);
    }

    public function prioridad()
    {
        return $this->belongsTo(TramitePrioridad::class);
    }

    public function remito()
    {
        return $this->belongsTo(TramiteRemito::class,'numero_emision','numero_emision');
    }

    public function getFechaRecepcionAttribute($value){

        if($value){
            return Carbon::parse($value)->format('d-m-Y H:i:s');
        }
    }

    public function getCanAttribute(){

        $acciones = new stdClass;
        $acciones->edit = false;
        $acciones->atender = false;        

        if($this->estado_id==TramiteEstado::ID_DESTINO_ESTADO_NO_LEIDO || $this->estado_id == TramiteEstado::ID_DESTINO_ESTADO_RECIBIDO || $this->estado_id == TramiteEstado::ID_DESTINO_ESTADO_ARCHIVADO){
            $acciones->edit = true;
        }

        if($this->estado_id==TramiteEstado::ID_DESTINO_ESTADO_RECIBIDO  || $this->estado_id==TramiteEstado::ID_DESTINO_ESTADO_DERIVADO){
            $acciones->atender = true;
        }

        return $acciones;
    }
}
