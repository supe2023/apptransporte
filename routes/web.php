<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','AppController@app');


Route::get('/depositoImagenCtc/{id}','Deposito\DepositoImagenWebController@index')->name('depositoImagenCtc');
Route::resource('depositoImagen','Deposito\DepositoImagenWebController')->except(['index']);

//reportes
Route::get('/reporte-boleta-internamiento/{id}','Reporte\ReporteController@boletaInternamiento');
Route::get('/reporte-acta-entrega/{id}','Reporte\ReporteController@actaEntrega');
Route::get('/reporte-orden-liberacion/{id}','Reporte\ReporteController@ordenLiberacion')->name('reporte-orden-liberacion');

//fraccionamiento resolución
Route::get('/reporte/fraccionamiento/fraccionamiento-resolucion/{id}','Reporte\ReporteController@fraccionamientoResolucion')->name('reporte-fraccionamiento-resolucion');
Route::get('/reporte/fraccionamiento/fraccionamiento-resolucion-perdida/{id}','Reporte\ReporteController@fraccionamientoResolucionPerdida')->name('reporte-fraccionamiento-resolucion-perdida');

//fraccionamiento solicitud
Route::get('/reporte/fraccionamiento/fraccionamiento-dj/{id}','Reporte\ReporteController@fraccionamientoDj')->name('reporte-fraccionamiento-dj');
Route::get('/reporte/fraccionamiento/fraccionamiento-dj-coactivo/{id}','Reporte\ReporteController@fraccionamientoDjCoactivo')->name('reporte-fraccionamiento-dj-coactivo');

//fraccionamiento listado inicial
Route::get('/fraccionar-mi-papeleta','Fraccionamiento\FraccionamientoWebController@index')->name('fraccionar-mi-papeleta');

//normal
Route::get('/fraccionar','Fraccionamiento\FraccionamientoWebController@showFormGenerarSolicitud')->name('fraccionar');

Route::resource('/fraccionar','Fraccionamiento\FraccionamientoWebController')->only(['store','update']);
Route::get('/fraccionar/form-enviar-solicitud/{id}','Fraccionamiento\FraccionamientoWebController@showFormEnviarSolicitud')->name('show-form-enviar-solicitud');
Route::post('/fraccionar/fraccionamiento-enviar-solicitud','Fraccionamiento\FraccionamientoWebController@enviarSolicitud')->name('fraccionamiento-enviar-solicitud');
Route::get('/fraccionar/success/{id}','Fraccionamiento\FraccionamientoWebController@successFraccionamiento')->name('fraccionamiento-success');

//coacivo
Route::get('/fraccionar/coactivo','Fraccionamiento\FraccionamientoWebCoactivoController@showFormGenerarSolicitud')->name('fraccionar-coactivo');
Route::resource('/fraccionar-coactivo','Fraccionamiento\FraccionamientoWebCoactivoController')->only(['store','update']);
Route::get('/fraccionar/coactivo/form-enviar-solicitud/{id}','Fraccionamiento\FraccionamientoWebCoactivoController@showFormEnviarSolicitud')->name('show-form-enviar-solicitud-coactivo');
Route::post('/fraccionar/coactivo/fraccionamiento-enviar-solicitud','Fraccionamiento\FraccionamientoWebCoactivoController@enviarSolicitud')->name('fraccionamiento-enviar-solicitud-coactivo');
Route::get('/fraccionar/coactivo/success/{id}','Fraccionamiento\FraccionamientoWebCoactivoController@successFraccionamiento')->name('fraccionamiento-success-coactivo');

/*registro*/

//fraccionamiento listado inicial
Route::get('/fraccionar-mi-papeleta-manual','FraccionamientoManual\FraccionamientoWebController@index')->name('fraccionar-mi-papeleta-manual');

//normal
Route::get('/fraccionar-manual','FraccionamientoManual\FraccionamientoWebController@showFormGenerarSolicitud')->name('fraccionar-manual');
Route::resource('/fraccionar-manual','FraccionamientoManual\FraccionamientoWebController')->only(['store','update']);
Route::get('/fraccionar/form-enviar-solicitud-manual/{id}','FraccionamientoManual\FraccionamientoWebController@showFormEnviarSolicitud')->name('show-form-enviar-solicitud-manual');
Route::post('/fraccionar/fraccionamiento-enviar-solicitud-manual','FraccionamientoManual\FraccionamientoWebController@enviarSolicitud')->name('fraccionamiento-enviar-solicitud-manual');
Route::get('/fraccionar/success-manual/{id}','FraccionamientoManual\FraccionamientoWebController@successFraccionamiento')->name('fraccionamiento-success-manual');

//coacivo
Route::get('/fraccionar/coactivo-manual','FraccionamientoManual\FraccionamientoWebCoactivoController@showFormGenerarSolicitud')->name('fraccionar-coactivo-manual');
Route::resource('/fraccionar-coactivo-manual','FraccionamientoManual\FraccionamientoWebCoactivoController')->only(['store','update']);
Route::get('/fraccionar/coactivo/form-enviar-solicitud-manual/{id}','FraccionamientoManual\FraccionamientoWebCoactivoController@showFormEnviarSolicitud')->name('show-form-enviar-solicitud-coactivo-manual');
Route::post('/fraccionar/coactivo/fraccionamiento-enviar-solicitud-manual','FraccionamientoManual\FraccionamientoWebCoactivoController@enviarSolicitud')->name('fraccionamiento-enviar-solicitud-coactivo-manual');
Route::get('/fraccionar/coactivo/success-manual/{id}','FraccionamientoManual\FraccionamientoWebCoactivoController@successFraccionamiento')->name('fraccionamiento-success-coactivo-manual');

/**/

//consulta
Route::get('/fraccionar/contacto','Fraccionamiento\FraccionamientoWebController@showFormContacto')->name('fraccionamiento-contacto');
Route::post('/fraccionar/contacto-enviar','Fraccionamiento\FraccionamientoWebController@enviarConsulta')->name('fraccionamiento-contacto-enviar');
Route::get('/fraccionar/contacto/success','Fraccionamiento\FraccionamientoWebController@successConsulta')->name('fraccionamiento-success-contacto');


//exportar
Route::get('exportarFraccionamiento','Dashboard\DashboardController@exportarFraccionamiento');


//apelación
Route::get('/reporte/apelacion/remito/{id}','Reporte\ReporteController@remito');
Route::get('/reporte/apelacion/cargo/{id}','Reporte\ReporteController@cargo');
Route::get('/reporte/apelacion/cargo-notificacion/{nro_orden}','Reporte\ReporteController@cargoNotificacion');
Route::get('/reporte/apelacion/informe/{id}','Reporte\ReporteController@informe');
Route::get('/reporte/apelacion/remito-files-acumulado/{id}','Reporte\ReporteController@filesAcumulado');

//test
Route::get('/test','Fraccionamiento\FraccionamientoController@test');

//login
Route::get('/login','IntegracionController@login');


//tramite
Route::get('/reporte/tramite/hoja-ruta/{id}','Reporte\ReporteController@tramiteHojaRuta');




//nulidad
Route::get('/reporte/nulidad/remito/{id}','Reporte\ReporteController@remitonulidad');
Route::get('/reporte/nulidad/cargo/{id}','Reporte\ReporteController@cargonulidad');
Route::get('/reporte/nulidad/remito-files-acumulado/{id}','Reporte\ReporteController@filesAcumuladoNulidad');

