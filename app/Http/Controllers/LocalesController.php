<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cleopatra;
use App\Model\Compra;
use App\Model\Local;
use App\Model\Proveedor;
use App\Model\TipoDeIVA;
use App\Model\MedioDePago;
use App\Model\UsoCajaChica;
use App\Model\RetiroDeEfectivo;
use App\Model\IngresoFueraDeSistema;
use App\Model\Comprobante;
use App\Model\Usuario;
use App\Model\Empleado;
use App\Model\Deposito;

class LocalesController extends Controller
{
    public function crearLocal(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        
        $nombre = strtoupper($peticion['local']['nombre']);
        
        $local = Local::searchByName($nombre);
        
        if($local){
            return new \Illuminate\Http\JsonResponse(['error'=>'Ya existe un local con ese nombre'], 404);
        }
        
        $data = new \stdClass();
        $data->nombre = $nombre;
        $local = Local::registrar($data);
        
        $data->local = $local;
        $data->nombre = 'DEPOSITO ' . $nombre;
        $data->principal = TRUE;
        $deposito = Deposito::registrar($data);
        
        return new \Illuminate\Http\JsonResponse(['local'=>$local]);
    }
    
    public function modificar(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
           
        $id = strtoupper($peticion['local']['id']);
        
        $local = Local::searchById($id);
        
        if(!$local){
            return new \Illuminate\Http\JsonResponse(['error'=>'No existe el local indicado'], 404);
        }
        
        $data = new \stdClass();
        $data->nombre = strtoupper($peticion['local']['nombre']);
        try {
            $local = $local->modificar($data);
        } catch (\Exception $e) {
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        
        return new \Illuminate\Http\JsonResponse(['local'=>$local]);
    }
    
    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        $data = new \stdClass();
        if(array_key_exists('usuario', $peticion)){
            $usuario = Empleado::getEmpleadoByName($peticion['usuario']);
            $data->empleado = $usuario;
        }
        
        return new \Illuminate\Http\JsonResponse(['locales'=>Local::searchByData($data)]);
    }
    
    public function getIVAs(Request $request){
        return new \Illuminate\Http\JsonResponse(['ivas'=>TipoDeIVA::searchByData()]);
    }
    
    public function getCajas(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        
        $local = Local::searchById($codigoLocal) ;
        
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $cajas = $local->getCajas();
        
        return new \Illuminate\Http\JsonResponse(['cajas'=>$cajas]);
    }
    
    public function usoCajaChica(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado no existe'], 404);
        }
        
        $vendedor = null;
        if (!array_key_exists('vendedor', $peticion)){
            $vendedor = $operador;
        }else{
            $vendedor = Usuario::getByName($peticion['vendedor']);
        }
        
        if(!$vendedor){
            return new \Illuminate\Http\JsonResponse(['error'=>'El vendedor indicado no existe'], 404);
        }
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        
        $local = Local::searchById($codigoLocal) ;
        
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        $monto = $peticion['comprobante']['monto'];
        $observaciones = $peticion['comprobante']['observaciones'];
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        /*Obtenemos el medio de pago y la caja asociada*/
        $medioPago = MedioDePago::getEfectivo();
        $caja = $local->getCaja($medioPago);
        if(!$caja){
            return new \Illuminate\Http\JsonResponse(['error'=>'El local no tiene habilitada la caja de efectivo'], 404);
        }
        
        $fecha = Cleopatra::now();
        /*1. Creamos el comprobante por el monto*/
        $comprobante = UsoCajaChica::registrar($fecha, 0, $operador, $vendedor);
        $comprobante->addRenglon(null, 1, $monto, $observaciones);
        
        /*2. Registramos el pago*/
        $comprobante->pagar($medioPago, $monto);
        
        /*3. Registramos el movimiento de la caja*/
        $caja->recibirPago($comprobante, -$monto, $fecha);
        
        /*Generamos la compra*/
        $proveedor = Proveedor::getProveedorPorDefecto();
        $compra = Compra::registrar($local, $operador, $vendedor, $proveedor, $fecha);
        $compra->addRenglon(null, 1);
        /*Asociar la factura a la compra*/
        $compra->asociarComprobante($comprobante);
        
        $comprobante = Comprobante::searchById($comprobante->comprobante__id);
        return new \Illuminate\Http\JsonResponse(['comprobante'=>$comprobante], 200);
    }
    
    public function ingresoFueraDeSistema(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado no existe'], 404);
        }
        
        $vendedor = null;
        if (!array_key_exists('vendedor', $peticion)){
            $vendedor = $operador;
        }else{
            $vendedor = Usuario::getByName($peticion['vendedor']);
        }
        
        if(!$vendedor){
            return new \Illuminate\Http\JsonResponse(['error'=>'El vendedor indicado no existe'], 404);
        }
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        
        $local = Local::searchById($codigoLocal) ;
        
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        $monto = $peticion['comprobante']['monto'];
        $observaciones = $peticion['comprobante']['observaciones'];
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        /*Obtenemos el medio de pago y la caja asociada*/
        $medioPago = MedioDePago::getEfectivo();
        $caja = $local->getCaja($medioPago);
        if(!$caja){
            return new \Illuminate\Http\JsonResponse(['error'=>'El local no tiene habilitada la caja de efectivo'], 404);
        }
        
        $fecha = Cleopatra::now();
        /*1. Creamos el comprobante por el monto*/
        $comprobante = IngresoFueraDeSistema::registrar($fecha, 0, $operador, $vendedor);
        $comprobante->addRenglon(null, 1, $monto, $observaciones);
        
        /*2. Registramos el pago*/
        $comprobante->pagar($medioPago, $monto);
        
        /*3. Registramos el movimiento de la caja*/
        $caja->recibirPago($comprobante, $monto, $fecha);
        
        $comprobante = Comprobante::searchById($comprobante->comprobante__id);
        return new \Illuminate\Http\JsonResponse(['comprobante'=>$comprobante], 200);
    }
    
    public function retiroDeEfectivo(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado no existe'], 404);
        }
        
        $vendedor = null;
        if (!array_key_exists('vendedor', $peticion)){
            $vendedor = $operador;
        }else{
            $vendedor = Usuario::getByName($peticion['vendedor']);
        }
        
        if(!$vendedor){
            return new \Illuminate\Http\JsonResponse(['error'=>'El vendedor indicado no existe'], 404);
        }
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        
        $local = Local::searchById($codigoLocal) ;
        
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        $monto = $peticion['comprobante']['monto'];
        $observaciones = $peticion['comprobante']['observaciones'];
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        /*Obtenemos el medio de pago y la caja asociada*/
        $medioPago = MedioDePago::getEfectivo();
        $caja = $local->getCaja($medioPago);
        if(!$caja){
            return new \Illuminate\Http\JsonResponse(['error'=>'El local no tiene habilitada la caja de efectivo'], 404);
        }
        
        $fecha = Cleopatra::now();
        /*1. Creamos el comprobante por el monto*/
        $comprobante = RetiroDeEfectivo::registrar($fecha, 0, $operador, $vendedor);
        $comprobante->addRenglon(null, 1, $monto, $observaciones);
        
        /*2. Registramos el pago*/
        $comprobante->pagar($medioPago, $monto);
        
        /*3. Registramos el movimiento de la caja*/
        $caja->recibirPago($comprobante, -$monto, $fecha);
        
        $comprobante = Comprobante::searchById($comprobante->comprobante__id);
        return new \Illuminate\Http\JsonResponse(['comprobante'=>$comprobante], 200);
    }
    
    public function getMovimientosDeCaja(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        $codigoCaja = strtoupper($peticion['caja']['codigo']);
        
        $fechaDesde = null;
        if(array_key_exists('fechadesde', $peticion)){
            $fechaDesde = $peticion['fechadesde'];
            $fechaDesde = Cleopatra::str2date($fechaDesde, 'd/m/Y')->setTime(0,0,0);
        }
        
        $fechaHasta = null;
        if(array_key_exists('fechahasta', $peticion)){
            $fechaHasta = $peticion['fechahasta'];
            $fechaHasta = Cleopatra::str2date($fechaHasta, 'd/m/Y')->setTime(23,59,59);
            
        }
        
        
        $local = Local::searchById($codigoLocal) ;
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        $caja = $local->getCajaPorId($codigoCaja);
        if(!$caja){
            $error = true;
            $mensaje = "<br>El codigo de caja no es correcto";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $movimientos = $caja->getMovimientos($fechaDesde, $fechaHasta);
        
        return new \Illuminate\Http\JsonResponse(['movimientos'=>$movimientos]);
        
    }
}


