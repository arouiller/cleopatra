<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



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

/*Cleopatra*/
Route::group(['prefix' => 'cleopatra'], function(){
    Route::post('versiones', [
        'uses' => 'CleopatraController@versiones'
    ]);
});

/*Entidades*/
Route::group(['prefix' => 'entidades'], function() {
    Route::post('listar', [
        'uses' => 'EntidadesController@listar'
    ]);
});
    
/*Agenda*/
Route::group(['prefix' => 'agenda'], function(){
    Route::post('getagendas', [
        'uses' => 'AgendaController@getAgendas'
    ]);
    Route::post('registraragenda', [
        'uses' => 'AgendaController@registrarAgenda'
    ]);
    Route::post('modificaragenda', [
        'uses' => 'AgendaController@modificarAgenda'
    ]);
    Route::post('geteventos', [
        'uses' => 'AgendaController@getEventos'
    ]);
    Route::post('registrarevento', [
        'uses' => 'AgendaController@registrarEvento'
    ]);
    Route::post('eliminarevento', [
        'uses' => 'AgendaController@eliminarEvento'
    ]);
    Route::post('habilitardeshabilitar', [
        'uses' => 'AgendaController@habilitarDeshabilitar'
    ]);
});

/*Menues*/
Route::group(['prefix' => 'menues'], function(){
    Route::post('listar', [
        'uses' => 'MenuesController@listar'
    ]);
});

/*Reportes*/
Route::group(['prefix' => 'reportes'], function(){
    Route::post('ventasporarticulo', [
        'uses' => 'ReportesController@getVentasDeArticulos'
    ]);
});

/*Usuario*/
Route::group(['prefix' => 'usuario'], function() {
    Route::post('login', [
        'uses' => 'UserController@login'
    ]);
    
    Route::post('setlocales', [
        'uses' => 'UserController@setLocales'
    ]);
    
    Route::post('usuarios', [
        'uses' => 'UserController@getEmpleados'
    ]);
    
    Route::post('cambiarpassword', [
        'uses' => 'UserController@cambiarPassword'
    ]);
    
    Route::post('getmenues', [
        'uses' => 'UserController@getMenues'
    ]);
    
    Route::post('setmenues', [
        'uses' => 'UserController@setMenues'
    ]);
    
    Route::post('registrar', [
        'uses' => 'UserController@registrar'
    ]);
});

/*Compras*/
Route::group(['prefix' => 'compras'], function() {
    Route::post('comprarmercaderia', [
        'uses' => 'ComprasController@comprarMercaderia'
    ]);
});

/*Proveedores*/
Route::group(['prefix' => 'proveedores'], function() {
    Route::post('listar', [
        'uses' => 'ProveedoresController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'ProveedoresController@registrar'
    ]);
    
    Route::post('modificar', [
        'uses' => 'ProveedoresController@modificar'
    ]);
    
    Route::post('getcomprobantes', [
        'uses' => 'ProveedoresController@getComprobantesDeProveedor'
    ]);
    
    Route::post('registrarpago', [
        'uses' => 'ProveedoresController@registrarPago'
    ]);
    
    Route::post('registrarnotadedebito', [
        'uses' => 'ProveedoresController@registrarNotaDeDebito'
    ]);

    Route::post('registrarnotadecredito', [
        'uses' => 'ProveedoresController@registrarNotaDeCredito'
    ]);
    /*
    Route::post('registrarpresupuesto', [
        'uses' => 'ClientesController@registrarPresupuesto'
    ]);
    */
});

/*Clientes*/
Route::group(['prefix' => 'clientes'], function() {
    Route::post('listar', [
        'uses' => 'ClientesController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'ClientesController@registrar'
    ]);
    
    Route::post('modificar', [
        'uses' => 'ClientesController@modificar'
    ]);
    
    Route::post('getcomprobantes', [
        'uses' => 'ClientesController@getComprobantesDeCliente'
    ]);
    
    Route::post('getpresupuestos', [
        'uses' => 'ClientesController@getPresupuestosDeCliente'
    ]);
    
    Route::post('registrarpago', [
        'uses' => 'ClientesController@registrarPago'
    ]);
    
    Route::post('registrarnotadedebito', [
        'uses' => 'ClientesController@registrarNotaDeDebito'
    ]);
    
    Route::post('registrarnotadecredito', [
        'uses' => 'ClientesController@registrarNotaDeCredito'
    ]);
    
    Route::post('registrarpresupuesto', [
        'uses' => 'ClientesController@registrarPresupuesto'
    ]);
});

/*Locales*/
Route::group(['prefix' => 'locales'], function() {
    Route::post('listar', [
        'uses' => 'LocalesController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'LocalesController@crearLocal'
    ]);
    
    Route::post('modificar', [
        'uses' => 'LocalesController@modificar'
    ]);
    
    Route::post('ivas', [
        'uses' => 'LocalesController@getIVAs'
    ]);
    
    Route::post('cajas', [
        'uses' => 'LocalesController@getCajas'
    ]);
    
    Route::post('movimientosdecajas', [
        'uses' => 'LocalesController@getMovimientosDeCaja'
    ]);
    
    Route::post('usocajachica', [
        'uses' => 'LocalesController@usoCajaChica'
    ]);
    
    Route::post('ingresofueradesistema', [
        'uses' => 'LocalesController@ingresoFueraDeSistema'
    ]);
    Route::post('retirodeefectivo', [
        'uses' => 'LocalesController@retiroDeEfectivo'
    ]);
});

/*Marca*/
Route::group(['prefix' => 'marcas'], function(){
    Route::post('get', [
        'uses' => 'MarcasController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'MarcasController@registrar'
    ]);
    
    Route::post('cambiarnombre', [
        'uses' => 'MarcasController@cambiarNombre'
    ]);
});

/*Catalogo*/
Route::group(['prefix' => 'catalogos'], function(){
    Route::post('get', [
        'uses' => 'CatalogosController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'CatalogosController@registrar'
    ]);
    
    Route::post('cambiarnombre', [
        'uses' => 'CatalogosController@cambiarNombre'
    ]);
});

/*Parametros*/
Route::group(['prefix' => 'parametros'], function(){
    Route::post('getvalordolar', [
        'uses'=>'ParametrosController@getCotizacionDolar'
    ]);
    
    Route::post('cambiarcotizaciondolar', [
        'uses'=>'ParametrosController@cambiarCotizacionDolar'
    ]);
    
    /*Route::get('cambiopreciodolar', [
        'uses' => 'ArticulosController@cambiopreciodolar'
    ]);*/
    
    Route::post('get', [
        'uses'=>'ParametrosController@get'
    ]);
    Route::post('save', [
        'uses'=> 'ParametrosController@guardar'
    ]);
});

/*Depositos*/
Route::group(['prefix' => 'depositos'], function(){
    Route::post('listar', [
        'uses' => 'DepositosController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'DepositosController@registrar'
    ]);
    
    Route::post('cambiarnombre', [
        'uses' => 'DepositosController@cambiarNombre'
    ]);
    
    Route::post('recibirmercaderia', [
        'uses' => 'DepositosController@recibirMercaderia'
    ]);
    
    Route::post('transferir', [
        'uses' => 'DepositosController@transferirADeposito'
    ]);
    
    Route::post('ajustarstock', [
        'uses' => 'DepositosController@ajustarStock'
    ]);
});

/*Listas de precios*/
Route::group(['prefix' => 'listasdeprecios'], function(){
    Route::post('listar', [
        'uses' => 'ListasDePreciosController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'ListasDePreciosController@registrar'
    ]);
    
    Route::post('cambiarnombre', [
        'uses' => 'ListasDePreciosController@cambiarNombre'
    ]);
    
    Route::post('cambiarprecios', [
        'uses' => 'ListasDePreciosController@cambiarPrecios'
    ]);
});

/*Articulos*/
Route::group(['prefix' => 'articulos'], function(){
    
    Route::post('cambiarapreciodolar', [
        'uses' => 'ArticulosController@cambiarAPrecioDolar'
    ]);
    
    Route::post('listar', [
        'uses' => 'ArticulosController@listar'
    ]);
    
    Route::post('registrar', [
        'uses' => 'ArticulosController@registrar'
    ]);
    
    Route::post('modificar', [
        'uses' => 'ArticulosController@modificar'
    ]);
});

/*Ventas*/
Route::group(['prefix' => 'ventas'], function(){
    Route::post('comisiones', [
        'uses' => 'VentasController@getComisiones'
    ]);
    
    Route::post('comisionesdetalladas', [
        'uses' => 'VentasController@getDetalleComisiones'
    ]);
    
    Route::post('consultaporarticulo', [
        'uses' => 'VentasController@getVentasDeArticulos'
    ]);
    
    Route::post('registrar', [
        'uses' => 'VentasController@registrarVenta'
    ]);
    
    Route::post('devolucion', [
        'uses' => 'VentasController@registrarDevolucion'
    ]);
    
    Route::post('resumendedia', [
        'uses' => 'VentasController@resumenDeDia'
    ]);
    
    Route::post('resumendiario', [
        'uses' => 'VentasController@resumenDiario'
    ]);
    
    Route::post('resumenmensual', [
        'uses' => 'VentasController@resumenmensual'
    ]);
    
    Route::post('resumenanual', [
        'uses' => 'VentasController@resumenAnual'
    ]);
});

/*Comprobantes*/
Route::group(['prefix' => 'comprobante'], function(){

    Route::get('pdf/{id}', [
        'uses' => 'ComprobantesController@getPDF'
    ]);
    
    Route::post('vercomprobante', [
        'uses' => 'ComprobantesController@get'
    ]);
    
});


/*Pruebas*/
Route::get('prueba/{id}', 'AuxController@prueba');

Route::post('export/excel', 'ExportController@toExcel');

Route::get('exportar', 'TiendaNubeController@exportCsv');


