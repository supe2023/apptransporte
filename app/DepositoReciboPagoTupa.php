<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepositoReciboPagoTupa extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'DEPOSITO_recibo_pagoTupa';   
    
    protected $primaryKey = 'id_itempago';    

    public $timestamps = false;   

}
