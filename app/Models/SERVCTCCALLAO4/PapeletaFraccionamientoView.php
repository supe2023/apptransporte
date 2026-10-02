<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PapeletaFraccionamientoView extends Model
{
    protected $connection = 'sqlsrv_saitt';

    protected $table = 'PapeletaFraccionamientoView';
    
    protected $primaryKey = 'ID_PAPELETA';    

    public $timestamps = false;

    public function getFecPapeletaFormateadoAttribute()
    {
        return Carbon::parse($this->FEC_PAPELETA)->format('d/m/Y');
    }

    public function papeleta_estado()
    {
        return $this->belongsTo(PapeletaEstadoView::class,'ID_PAPELETA','ID_PAPELETA');
    }
}
