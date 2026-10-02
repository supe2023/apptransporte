<?php

use App\SeguridadRole;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//api seguridad
Route::group(['prefix' => 'security'], function () {

    Route::post('/token', 'Auth\AuthController@login');   

});

//api consulta papeleta
Route::middleware(['auth:api', 'scope:admin,apictc'])->group(function () {
    
    Route::post('/papeleta/pagopendiente','Papeleta\PapeletaController@pagoPendiente');
    Route::post('/pagotupa/registrar','PagoTupa\PagoTupaController@registrar');
    Route::post('/pagotupa/extornar','PagoTupa\PagoTupaController@extornar');

});


    
/*     Route::post('/papeleta/pagopendiente','Papeleta\PapeletaController@pagoPendiente');
    Route::post('/pagotupa/registrar','PagoTupa\PagoTupaController@registrar');
    Route::post('/pagotupa/extornar','PagoTupa\PagoTupaController@extornar'); */

//
Route::group(['prefix' => 'auth'], function () {

    Route::post('/login', 'Auth\AuthController@login');    
    // Route::post('/login', 'Seguridad\AuthController@login');
    
    $roles = SeguridadRole::all()->pluck('name')->toArray();
        
    $roles_in ='';

    foreach($roles as $value){
        $roles_in .=$value.',' ;
    }

    Route::middleware(['auth:api', "scope:$roles_in"])->group(function () {
        Route::post('/logout', 'Auth\AuthController@logout');
        Route::post('/user', 'Auth\AuthController@user');
        Route::post('/changePassword', 'Auth\AuthController@changePassword');    
        Route::get('/permission', 'Auth\AuthController@permission');
    });

    Route::middleware(['auth:api', 'scope:admin'])->group(function () {
        Route::post('/register', 'Auth\AuthController@register');    
        Route::post('/updatePassword', 'Auth\AuthController@updatePassword');
    });
});


Route::middleware(['auth:api'])->group(function () {

    /**
     * Dashboard
     */
    

    Route::group(['prefix'=>'dashboard'], function(){
        Route::post('/papeletaSegunSituacion', 'Dashboard\DashboardController@papeletaSegunSituacion');
        Route::post('/papeletaSegunMes', 'Dashboard\DashboardController@papeletaSegunMes');
        Route::post('/detalle', 'Dashboard\DashboardController@detalle');
        Route::post('/vehiculosIngresados', 'Dashboard\DashboardController@vehiculosIngresados');
        Route::post('/vehiculosRetirados', 'Dashboard\DashboardController@vehiculosRetirados');
        Route::post('/byDiasIngresados', 'Dashboard\DashboardController@byDiasIngresados');
        Route::post('/byDiasRetirados', 'Dashboard\DashboardController@byDiasRetirados');
        Route::post('/resumenVehiculosIR', 'Dashboard\DashboardController@resumenVehiculosIR');
        Route::post('/recaudacionDeposito', 'Dashboard\DashboardController@recaudacionDeposito');
        Route::post('/vehiculosPenLibVal', 'Dashboard\DashboardController@vehiculosPenLibVal');
        Route::post('/vehiculosIngresadosVehiculos', 'Dashboard\DashboardController@vehiculosIngresadosVehiculos');
        Route::post('/recaudacionByPeriodo', 'Dashboard\DashboardController@recaudacionByPeriodo');
        Route::post('/recaudacionByTipoVehiculo', 'Dashboard\DashboardController@recaudacionByTipoVehiculo');
        Route::post('/fraccionamiento', 'Dashboard\DashboardController@fraccionamiento');
        Route::post('/detalleFraccionamiento', 'Dashboard\DashboardController@detalleFraccionamiento');
       
    });

    /**
     * Deposito
     */
    Route::group(['prefix'=>'deposito'], function(){

        Route::post('/ordenLiberacion', 'Deposito\OrdenLiberacionController@index');        
        Route::post('/aprobarOrdenLiberacion', 'Deposito\OrdenLiberacionController@aprobarOrdenLiberacion'); 
        Route::resource('/depositoPapeleta', 'Deposito\DepositoPapeletaController')->only(['index','edit']);          
        Route::resource('/depositoImagen', 'Deposito\DepositoImagenController')->only(['index','store','destroy']); 
        Route::resource('/depositoInternamiento', 'Deposito\DepositoInternamientoController')->only(['index','store','edit','update','destroy']);     
        Route::resource('/parametros', 'Parametro\ParametroController')->only(['index']);           
        Route::resource('/tipoPapeleta', 'TipoPapeleta\TipoPapeletaController')->only(['index']);
        Route::resource('/tipoInfraccion', 'TipoInfraccion\TipoInfraccionController')->only(['index']);
        Route::resource('/tipoPapeletaInfraccion', 'TipoPapeleta\TipoPapeletaInfraccionController')->only(['index']);
        Route::post('/datosByPapeleta', 'Deposito\DepositoInternamientoController@datosByPapeleta');
        Route::post('/solicitaOrdenLibertad', 'Deposito\OrdenLiberacionController@solicitaOrdenLibertad'); 
        //
        Route::get('/inventario', 'Detalle\DetalleController@inventario');
        Route::resource('/depositoInternamientoInventario','Deposito\DepositoInternamientoInventarioController')->only(['index','store','destroy']);  
        
        //fraccionamiento
        Route::resource('/fraccionamiento','Fraccionamiento\FraccionamientoController')->only(['index']);      
        Route::post('/fraccionamiento/aprobar','Fraccionamiento\FraccionamientoController@aprobar'); 
        Route::post('/fraccionamiento/desaprobar/con-expediente','Fraccionamiento\FraccionamientoController@desaprobarConExpediente');
        Route::post('/fraccionamiento/desaprobar/sin-expediente','Fraccionamiento\FraccionamientoController@desaprobarSinExpediente');
        Route::post('/fraccionamiento/notificar','Fraccionamiento\FraccionamientoController@notificar');

        //remito
        Route::resource('/apelacion/remito','Apelacion\RemitoController');
        Route::post('/apelacion/remito/emitir','Apelacion\RemitoController@emitir');
        Route::post('/apelacion/remito/referencia','Apelacion\RemitoController@referencia');        
        Route::post('/apelacion/remito/seguimiento','Apelacion\RemitoController@seguimiento');
        Route::post('/apelacion/remito/referenciaAll','Apelacion\RemitoController@referenciaAll');        
        Route::post('/apelacion/remito/seguimientoAll','Apelacion\RemitoController@seguimientoAll');
        Route::post('/apelacion/remito/nextNroDoc','Apelacion\RemitoController@nextNroDoc');
        Route::post('/apelacion/remito/cantidades','Apelacion\RemitoController@cantidades');

        //reclamo pendiente
        Route::get('/apelacion/reclamo/pendiente','Apelacion\ReclamoPendienteController@index');

        //reclamo procesado
        Route::post('/apelacion/reclamo/procesado/emitir','Apelacion\ReclamoProcesadoController@emitir');
        Route::post('/apelacion/reclamo/procesado/eliminar','Apelacion\ReclamoProcesadoController@eliminar');

         //destino
        Route::resource('/apelacion/destino','Apelacion\DestinoController');
        Route::post('/apelacion/destino/recepcionar','Apelacion\DestinoController@recepcionar');
        
        //tablas maestras
        Route::resource('/apelacion/dependencia','Apelacion\DependenciaController')->only(['index']);
        Route::resource('/apelacion/empleado','Apelacion\EmpleadoController')->only(['index']);        
        Route::resource('/apelacion/estado','Apelacion\EstadoController')->only(['index']);
        Route::resource('/apelacion/tipoDocumentoDependencia','Apelacion\TipoDocumentoDependenciaController')->only(['index']);
        Route::resource('/nulidad/tipoDocumentoDependenciaNulidad','Nulidad\TipoDocumentoDependenciaNulidadController')->only(['index']);
        Route::resource('/apelacion/subTipoDocumento','Apelacion\SubTipoDocumentoController')->only(['index']);
        
        //correlativo documento
        Route::resource('/apelacion/correlativo','Apelacion\CorrelativoController');
        Route::post('/apelacion/correlativo/nextNroDoc','Apelacion\CorrelativoController@nextNroDoc');

        //remito expediente
        Route::resource('/apelacion/remito-expediente','Apelacion\RemitoExpedienteController');

        //files
        Route::post('/apelacion/remito-files','Apelacion\RemitoController@files'); 
        Route::post('/nulidad/remito-files','Nulidad\NulidadController@files');

        //reporte distribucion
        Route::resource('/apelacion/distribucion','Reporte\ReporteDistribucionController');
        Route::get('/apelacion/getDatosExcel','Reporte\ReporteDistribucionController@getDatosExcel');
        Route::post('/apelacion/crearOrdenNotificacion','Reporte\ReporteDistribucionController@crearOrdenNotificacion');
        Route::get('/apelacion/getOrdenesNotificacion','Reporte\ReporteDistribucionController@getOrdenesNotificacion');
        Route::get('/apelacion/getCargosEscaneadosPorOrden','Reporte\ReporteDistribucionController@getCargosEscaneadosPorOrden');
        Route::get('/apelacion/descargarCargosEscaneadosPdf','Reporte\ReporteDistribucionController@descargarCargosEscaneadosPdf');
        
        //Nulidades
        Route::resource('/nulidad/recibidos','Nulidad\NulidadController');
        Route::resource('/nulidad/enviados','Nulidad\NulidadDestinoController');
        Route::resource('/nulidad/dependencia','Nulidad\DependenciaController')->only(['index']);
        Route::resource('/nulidad/recibidos/emitir','Nulidad\NulidadProcesoController');
        Route::resource('/nulidad/enviados/emitir','Nulidad\NulidadDestinoController');
        Route::post('/nulidad/recibidos/atender','Nulidad\NulidadController@atender');

        Route::post('/nulidad/remito-files','Nulidad\NulidadController@files'); 

        Route::resource('/nulidad/recibidos/update','Nulidad\NulidadDestinoController@update');
        Route::post('/nulidad/recibidos/referencia','Nulidad\NulidadController@referencia');        
        Route::post('/nulidad/recibidos/seguimiento','Nulidad\NulidadController@seguimiento');
        Route::post('/nulidad/recibidos/referenciaAll','Nulidad\NulidadController@referenciaAll');        
        Route::post('/nulidad/recibidos/seguimientoAll','Nulidad\NulidadController@seguimientoAll');
        Route::post('/nulidad/recibidos/nextNroDoc','Nulidad\NulidadController@nextNroDoc');
        Route::post('/nulidad/recibidos/cantidades','Nulidad\NulidadController@cantidades');
        Route::post('/nulidad/recibidos/dependencia','Nulidad\NulidadController@dependencia');
    });

    /**
     * Tramite
     */
    Route::prefix('tramite')->namespace('Tramite')->group(function (){

        
        //remito
        Route::resource('/remito','RemitoController');
        Route::post('/remito/emitir','RemitoController@emitir');
        Route::post('/remito/referencia','RemitoController@referencia');            
        Route::post('/remito/referenciaAll','RemitoController@referenciaAll');                
        Route::post('/remito/cantidades','RemitoController@cantidades');
        Route::post('/remito/nextNroDoc','RemitoController@nextNroDoc');

        //remito referencia adicional
        Route::get('/referencia-adicional/buscar','ReferenciaAdicionalController@buscar');
        Route::resource('/referencia-adicional','ReferenciaAdicionalController');    

        //destino
        Route::resource('/destino','DestinoController');
        Route::post('/destino/recepcionar','DestinoController@recepcionar');
        Route::post('/destino/anular','DestinoController@anular');
        Route::post('/destino/archivar','DestinoController@archivar');

        //mesa de partes
        Route::resource('/mp','MpController');
        Route::post('/mp/emitir','MpController@emitir');

        //tablas maestras
        Route::resource('/dependencia','DependenciaController')->only(['index']);        
        Route::get('/dependencia/byMpMpc','DependenciaController@byMpMpc');
        Route::get('/dependencia/byMpDes','DependenciaController@byMpDes');
        Route::resource('/empleado','EmpleadoController')->only(['index']);        
        Route::resource('/estado','EstadoController')->only(['index']);
        Route::resource('/tipoDocumento','TipoDocumentoController')->only(['index']);
        Route::resource('/tipoDocumentoDependencia','TipoDocumentoDependenciaController')->only(['index']);
        Route::get('/tipoDocumentoDependencia/byMp','TipoDocumentoDependenciaController@byMp');
        Route::resource('/motivo','MotivoController')->only(['index']);
        Route::resource('/grupo_documento','GrupoDocumentoController')->only(['index']);
        Route::resource('/origen','OrigenController')->only(['index']);
        Route::resource('/prioridad','PrioridadController')->only(['index']);
        Route::resource('/tipo_emision','TipoEmisionController')->only(['index']);
        Route::resource('/indicacion','IndicacionController')->only(['index']);
        Route::resource('/remitente','RemitenteController');
        Route::resource('/archivo','ArhivoController');
        Route::resource('/periodo','PeridoController');

        //Bandejas
        Route::resource('/bandeja','BandejaController')->only(['index']);
        Route::post('/bandeja/resumen','BandejaController@resumen');

    });

});


//test
Route::get('/test', 'Test\TestController@index');
