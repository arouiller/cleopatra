<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cleopatra;
use App\Model\Proveedor;
use App\Model\CuentaCorriente;
use App\Model\NotaDeCredito;
use App\Model\NotaDeDebito;
use App\Model\Recibo;
use App\Model\Presupuesto;
use App\Model\Local;
use App\Model\MedioDePago;
use App\Model\TipoDeIVA;
use App\Model\Articulo;
use App\Model\Venta;
use App\Model\Comprobante;
use App\Model\Usuario;

class ProveedoresController extends Controller
{
    
    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        if(array_key_exists('nombre', $peticion)){
            $data->nombre = $peticion['nombre'];
        }
        
        $proveedores = Proveedor::searchByData($data);
        
        return new \Illuminate\Http\JsonResponse(['proveedores'=>$proveedores]);
    }

    public function registrar(Request $request){
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['proveedor']['nombre']);
        $documento = strtoupper($peticion['proveedor']['documento']);
        $telefono = strtoupper($peticion['proveedor']['telefono']);
        $celular = strtoupper($peticion['proveedor']['celular']);
        
        $data = new \stdClass();
        $data->nombre = $nombre;
        $data->documento = $documento;
        $data->telefono = $telefono;
        $data->celular = $celular;

        $nuevoProveedor = Proveedor::registrar($data, TRUE);
        
        return new \Illuminate\Http\JsonResponse(['proveedor'=>$nuevoProveedor], 200);
    }
    
    public function modificar(Request $request){
        $peticion = $this->getPeticion($request);
        $id = strtoupper($peticion['proveedor']['id']);
        $nombre = strtoupper($peticion['proveedor']['nombre']);
        $documento = strtoupper($peticion['proveedor']['documento']);
        $telefono = strtoupper($peticion['proveedor']['telefono']);
        $celular = strtoupper($peticion['proveedor']['celular']);
        
        $data = new \stdClass();
        $data->nombre = $nombre;
        $data->documento = $documento;
        $data->telefono = $telefono;
        $data->celular = $celular;
        
        $proveedor = Proveedor::searchById($id);
        if(!$proveedor){
            return new \Illuminate\Http\JsonResponse(['error'=>"No existe el proveedor buscado"], 404);
        }
        
        $proveedor = $proveedor->modificar($data);
        
        return new \Illuminate\Http\JsonResponse(['proveedor'=>$proveedor], 200);
    }
    
    public function getComprobantesDeProveedor(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $idProveedor = strtoupper($peticion['proveedor']['codigo']);
        
        $proveedor = Proveedor::searchById($idProveedor);
        if(!$proveedor){
            return new \Illuminate\Http\JsonResponse(['error'=>"No existe el proveedor buscado"], 404);
        }
        
        /*Comentar*/
        /*$cuentaCorriente = CuentaCorriente::getCuentaCorrienteCliente($cliente);
        $comprobantes = $cuentaCorriente->registrarMoras();*/
        
        /*Descomentar*/
        $comprobantes = $proveedor->getComprobantes();
        
        return new \Illuminate\Http\JsonResponse(['comprobantes'=>$comprobantes], 200);
    }
    
    public function registrarPago(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado noe existe'], 404);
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
        
        $idProveedor = $peticion['proveedor']['id'];
        $fecha = Cleopatra::now();
        
        $monto_efectivo = 0;
        $monto_externo = 0;
        
        if(array_key_exists('pago', $peticion) && array_key_exists('efectivo', $peticion['pago'])){
            $monto_efectivo = $peticion['pago']['efectivo'];
        }
        
        if(array_key_exists('pago', $peticion) && array_key_exists('externo', $peticion['pago'])){
            $monto_externo = $peticion['pago']['externo'];
        }
        
        $observaciones = $peticion['pago']['observaciones'];
        
        $monto_total = $monto_efectivo + $monto_externo;
        
        if($monto_total <= 0){
            $error = true;
            $mensaje .= "<br>El monto total del pago debe ser mayor a 0";
        }
        
        $proveedor = Proveedor::searchById($idProveedor);
        if(!$proveedor){
            $error = true;
            $mensaje .= "<br>El proveedor indicado no existe";
        }
        
        $cuenta = $proveedor->CuentaCorriente;
        
        if(!$cuenta){
            $error = true;
            $mensaje .= "<br>El proveedor no tiene una cuenta corriente";
        }
        
        $mediosPago = [];
        if($local){
            if($monto_efectivo > 0){
                $medioPago = MedioDePago::getEfectivo();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja en efectivo";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$monto_efectivo, 'caja'=>$caja];
            }
            
            if($monto_externo > 0){
                $medioPago = MedioDePago::getExterno();
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$monto_externo, 'caja'=>null];
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        /*1. Registrar el recibo*/
        $recibo = Recibo::registrar($fecha, $proveedor, 0, $operador, $vendedor);
        $recibo->addRenglon(null, 1, $monto_total, $observaciones);
        
        /*2. Registrar los medios de pago*/
        foreach($mediosPago as $medioPago){
            $recibo->pagar($medioPago['medio'], $medioPago['monto']);
        }
        
        /*3. Registrar los movimientos de caja*/
        foreach($mediosPago as $medioPago){
            $caja = $medioPago['caja'];
            $monto = $medioPago['monto'];
            if($caja){
                $caja->recibirPago($recibo, -$monto, $fecha);
            }
        }
        
        /*4. Asociar el recibo a la cuenta corriente (recalcular)*/
        $cuenta->asociarComprobante($recibo, $monto_total);
        
        return new \Illuminate\Http\JsonResponse(['pago'=>$recibo, 'cuentacorriente'=>$cuenta], 200);
    }
    
    public function registrarNotaDeDebito(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado noe existe'], 404);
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
        
        $idProveedor = $peticion['proveedor']['id'];
        $monto = $peticion['notadedebito']['monto'];
        $fecha = Cleopatra::now();
        
        $proveedor = Proveedor::searchById($idProveedor);
        if(!$proveedor){
            return new \Illuminate\Http\JsonResponse(['error'=>"El proveedor indicado no existe"], 404);
        }
        
        $cuenta = $proveedor->CuentaCorriente;
        if(!$cuenta){
            return new \Illuminate\Http\JsonResponse(['error'=>"El proveedor no tiene una cuenta corriente"], 404);
        }
        
        $observaciones = $peticion['notadedebito']['observaciones'];
        
        $notaDeDebito = NotaDeDebito::registrar($fecha, $proveedor, 0, $operador, $vendedor);
        $notaDeDebito->addRenglon(null, 1, $monto, $observaciones);
        
        $cuenta->asociarComprobante($notaDeDebito, $monto);
        
        return new \Illuminate\Http\JsonResponse(['notadedebito'=>$notaDeDebito, 'cuentacorriente'=>$cuenta], 200);
    }
    
    public function registrarNotaDeCredito(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado noe existe'], 404);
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
        
        $idProveedor = $peticion['proveedor']['id'];
        $monto = $peticion['notadecredito']['monto'];
        $fecha = Cleopatra::now();
        
        $proveedor = Proveedor::searchById($idProveedor);
        if(!$proveedor){
            return new \Illuminate\Http\JsonResponse(['error'=>"El proveedor indicado no existe"], 404);
        }
        
        $cuenta = $proveedor->CuentaCorriente;
        if(!$cuenta){
            return new \Illuminate\Http\JsonResponse(['error'=>"El proveedor no tiene una cuenta corriente"], 404);
        }
        
        $observaciones = $peticion['notadecredito']['observaciones'];
        
        $notaDeCredito = NotaDeCredito::registrar($fecha, $proveedor, 0, $operador, $vendedor);
        $notaDeCredito->addRenglon(null, 1, $monto, $observaciones);
        
        $cuenta->asociarComprobante($notaDeCredito, $monto);
        
        return new \Illuminate\Http\JsonResponse(['notadecredito'=>$notaDeCredito, 'cuentacorriente'=>$cuenta], 200);
    }
    
    public function registrarPresupuesto(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        if (!array_key_exists('operador', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el usuario logueado'], 404);
        }
        
        $operador = Usuario::getByName($peticion['operador']);
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado noe existe'], 404);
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
        $codigoIVA = strtoupper($peticion['iva']['codigo']);
        $iva = TipoDeIVA::searchById($codigoIVA) ;
        if(!$iva){
            $error = true;
            $mensaje = "<br>El codigo de IVA no es correcto";
        }
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        $local = Local::searchById($codigoLocal) ;
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        $renglones = $peticion['renglones'];
        
        $aProcesar = [];
        foreach($renglones as $renglon){
            $errorRenglon = false;
            
            if(!$renglon['articulo'] && !$renglon['articulo']['codigo']){
                $error = true;
                $errorRenglon = true;
                $mensaje .= "<br>Falta el codigo de un articulo";
            }else{
                $articulo = Articulo::searchById($renglon['articulo']['codigo']);
                if(!$articulo){
                    $error = true;
                    $errorRenglon = true;
                    $mensaje .= "<br>Hay codigos de articulos no validos";
                }
            }
            
            if(!$renglon['cantidad']){
                $error = true;
                $errorRenglon = true;
                $mensaje .= "<br>Hay cantidades no indicadas";
            }else{
                $cantidad = $renglon['cantidad'];
            }
            
            if(!$renglon['preciounitario']){
                $error = true;
                $errorRenglon = true;
                $mensaje .= "<br>Hay precios unitarios no indicados";
            }else{
                $preciounitario = $renglon['preciounitario'];
            }
            
            if(array_key_exists('descripcion', $renglon)){
                $descripcion = $renglon['descripcion'];
            }else{
                $descripcion = $articulo->articulo__codigo . '. ' . $articulo->articulo__nombre;
            }
            
            
            if(!$errorRenglon){
                $aProcesar[] = [
                    'articulo'=>$articulo,
                    'cantidad'=>$cantidad,
                    'descripcion'=>$descripcion,
                    'preciounitario'=>$preciounitario,
                    'subtotal'=>$cantidad*$preciounitario
                ];
            }
        }
        
        $cliente = null;
        $cuentaCliente = null;
        
        if(!array_key_exists('cliente', $peticion) || !array_key_exists('codigo', $peticion['cliente'])){
            $error = true;
            $errorRenglon = true;
            $mensaje .= "<br>No esta indicado el cliente";
        }else{
            $idCliente = $peticion['cliente']['codigo'];
            $cliente = Cliente::searchById($idCliente);
            if(!$cliente){
                $error = true;
                $mensaje .= "<br>El cliente indicado no existe";
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        
        /*1. Registrar la venta*/
        $venta = Venta::registrarPresupuesto($local, $operador, $vendedor, $cliente, $fecha);
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $venta->addRenglon($articulo, $cantidad);
        }
        
        /*2. Registrar la factura*/
        $presupuesto = Presupuesto::registrar($fecha, $iva, $cliente, $operador, $vendedor);
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $descripcion = $renglon['descripcion'];
            $precioUnitario = $renglon['preciounitario'];
            $presupuesto->addRenglon($articulo, $cantidad, $precioUnitario, $descripcion);
        }
        
        /*Asociar la factura a la venta*/
        $venta->asociarComprobante($presupuesto);
        
        $comprobante = Comprobante::searchById($presupuesto->comprobante__id);
        
        return new \Illuminate\Http\JsonResponse(['factura'=>$comprobante], 200);
    }
}


