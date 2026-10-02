<?php

namespace App\Models\SERVCTCCALLAO4;

use Illuminate\Database\Eloquent\Model;

class SistemaPapeletaPago extends Model
{

    protected $connection = 'sqlsrv_saitt';

    protected $table = 'SISTEMA.PAPELETA_PAGO';

    protected $primaryKey = 'ID_PAPELETA_PAGO';

    public $timestamps = false;

    public function scopeIsActive($query)
    {
        return $query->where('INT_ELIMINAR',1);
    }

}
