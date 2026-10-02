<?php

namespace App\Models\SERVCTCCALLAO4;

use App\Traits\FechaTrait;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;

class SistemaReclamoPapeleta extends Model
{
    use FechaTrait;

    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.RECLAMO_PAPELETA';

    protected $primaryKey = 'ID_RECLAMO_PAPELETA';

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

    public function sistema_reclamo()
    {
        return $this->belongsTo(SistemaReclamo::class,'ID_RECLAMO','ID_RECLAMO')->where('INT_ELIMINAR',1);
    }

    public function sistema_papeleta()
    {
        return $this->belongsTo(SistemaPapeleta::class,'ID_PAPELETA','ID_PAPELETA')->where('INT_ELIMINAR',1);
    }

    public function getFecDocRespuestaFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_DOC_RESPUESTA)->format('d/m/Y');
    }

    public function getFechaTextAttribute()
    {
        return $this->getFechaDayMonthTextYear($this->FEC_DOC_RESPUESTA);
    }

    public function getSesion($username){
        $usuario = ($username == 'bandeja3' || $username == 'bandeja2') ? '73441776' : $username;
        $result = DB::connection('sqlsrv_saitt')->select("EXEC SISTEMA.FUN_GES_OBTENER_SESION $usuario");
        return $result[0]->ID_SESION;
    }

    public function getUsuarioId($username){
        $usuario = ($username == 'bandeja3' || $username == 'bandeja2') ? '73441776' : $username;
        $result = DB::connection('sqlsrv_saitt')->select("EXEC SISTEMA.FUN_GES_OBTENER_SESION $usuario");
        return $result[0]->ID_USUARIO;
    }
}
