<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cliente;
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
use App\Model\Cleopatra;

class ClientesController extends Controller
{
    
    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        if(array_key_exists('nombre', $peticion)){
            $data->nombre = $peticion['nombre'];
        }
        
        if(array_key_exists('apellido', $peticion)){
            $data->apellido = $peticion['apellido'];
        }
        
        $clientes = Cliente::searchByData($data);
        
        foreach($clientes as $cliente){
            $cuentaCorriente = CuentaCorriente::getCuentaCorrienteCliente($cliente);
            /*TODO: Revision registro de moras*/
            $comprobantes = $cuentaCorriente->registrarMoras();
        }
        
        $clientes = Cliente::searchByData($data);
        
        return new \Illuminate\Http\JsonResponse(['clientes'=>$clientes]);
    }

    public function registrar(Request $request){
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['cliente']['nombre']);
        $apellido = strtoupper($peticion['cliente']['apellido']);
        $documento = strtoupper($peticion['cliente']['documento']);
        $telefono = strtoupper($peticion['cliente']['telefono']);
        $celular = strtoupper($peticion['cliente']['celular']);
        
        $data = new \stdClass();
        $data->nombre = $nombre;
        $data->apellido = $apellido;
        $data->documento = $documento;
        $data->telefono = $telefono;
        $data->celular = $celular;

        $nuevoCliente = Cliente::registrar($data, TRUE);
        
        return new \Illuminate\Http\JsonResponse(['cliente'=>$nuevoCliente], 200);
    }
    
    public function modificar(Request $request){
        $peticion = $this->getPeticion($request);
        $id = strtoupper($peticion['cliente']['id']);
        $nombre = strtoupper($peticion['cliente']['nombre']);
        $apellido = strtoupper($peticion['cliente']['apellido']);
        $documento = strtoupper($peticion['cliente']['documento']);
        $telefono = strtoupper($peticion['cliente']['telefono']);
        $celular = strtoupper($peticion['cliente']['celular']);
        
        $data = new \stdClass();
        $data->nombre = $nombre;
        $data->apellido = $apellido;
        $data->documento = $documento;
        $data->telefono = $telefono;
        $data->celular = $celular;
        
        $cliente = Cliente::searchById($id);
        if(!$cliente){
            return new \Illuminate\Http\JsonResponse(['error'=>"No existe el cliente buscado"], 404);
        }
        
        $cliente = $cliente->modificar($data);
        
        if(array_key_exists('cuentacorriente', $peticion)){
            if(array_key_exists('limite', $peticion['cuentacorriente'])){
                $limite = $peticion['cuentacorriente']['limite'];
                $cliente->cambiarLimite($limite);
            }
        }
        
        return new \Illuminate\Http\JsonResponse(['cliente'=>$cliente], 200);
    }
    
    public function getComprobantesDeCliente(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $idCliente = strtoupper($peticion['cliente']['codigo']);
        
        $cliente = Cliente::searchById($idCliente);
        if(!$cliente){
            return new \Illuminate\Http\JsonResponse(['error'=>"No existe el cliente buscado"], 404);
        }
        
        /*TODO: Revision registro de moras*/
        $cuentaCorriente = CuentaCorriente::getCuentaCorrienteCliente($cliente);
        $comprobantes = $cuentaCorriente->registrarMoras();
        
        /*Descomentar*/
        $comprobantes = $cliente->getComprobantes();
        
        return new \Illuminate\Http\JsonResponse(['comprobantes'=>$comprobantes], 200);
    }
    
    public function getPresupuestosDeCliente(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $idCliente = strtoupper($peticion['cliente']['codigo']);
        
        $cliente = Cliente::searchById($idCliente);
        if(!$cliente){
            return new \Illuminate\Http\JsonResponse(['error'=>"No existe el cliente buscado"], 404);
        }
        
        $comprobantes = $cliente->getPresupuestos();
        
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
        
        $idCliente = $peticion['cliente']['id'];
        $fecha = Cleopatra::now();
        
        $monto_efectivo = 0;
        $monto_debito = 0;
        $monto_credito = 0;
        
        if(array_key_exists('pago', $peticion) && array_key_exists('efectivo', $peticion['pago'])){
            $monto_efectivo = $peticion['pago']['efectivo'];
        }
        
        if(array_key_exists('pago', $peticion) && array_key_exists('debito', $peticion['pago'])){
            $monto_debito = $peticion['pago']['debito'];
        }
        
        if(array_key_exists('pago', $peticion) && array_key_exists('credito', $peticion['pago'])){
            $monto_credito = $peticion['pago']['credito'];
        }
        
        $observaciones = $peticion['pago']['observaciones'];
        
        $monto_total = $monto_efectivo + $monto_debito + $monto_credito;
        
        if($monto_total <= 0){
            $error = true;
            $mensaje .= "<br>El monto total del pago debe ser mayor a 0";
        }
        
        $cliente = Cliente::searchById($idCliente);
        if(!$cliente){
            $error = true;
            $mensaje .= "<br>El cliente indicado no existe";
        }
        
        $cuenta = $cliente->CuentaCorriente;
        
        if(!$cuenta){
            $error = true;
            $mensaje .= "<br>El cliente no tiene una cuenta corriente";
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
            if($monto_debito > 0){
                $medioPago = MedioDePago::getTarjetaDeDebito();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para tarjetas de debito";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$monto_debito, 'caja'=>$caja];
            }
            if($monto_credito > 0){
                $medioPago = MedioDePago::getTarjetaDeCredito();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para tarjetas de credito";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$monto_credito, 'caja'=>$caja];
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        /*1. Registrar el recibo*/
        $recibo = Recibo::registrar($fecha, $cliente, 0, $operador, $vendedor);
        $recibo->addRenglon(null, 1, $monto_total, $observaciones);
        
        /*2. Registrar los medios de pago*/
        foreach($mediosPago as $medioPago){
            $recibo->pagar($medioPago['medio'], $medioPago['monto']);
        }
        
        /*3. Registrar los movimientos de caja*/
        foreach($mediosPago as $medioPago){
            $caja = $medioPago['caja'];
            $monto = $medioPago['monto'];
            $caja->recibirPago($recibo, $monto, $fecha);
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
        
        $idCliente = $peticion['cliente']['id'];
        $monto = $peticion['notadedebito']['monto'];
        $fecha = Cleopatra::now();
        
        $cliente = Cliente::searchById($idCliente);
        if(!$cliente){
            return new \Illuminate\Http\JsonResponse(['error'=>"El cliente indicado no existe"], 404);
        }
        
        $cuenta = $cliente->CuentaCorriente;
        if(!$cuenta){
            return new \Illuminate\Http\JsonResponse(['error'=>"El cliente no tiene una cuenta corriente"], 404);
        }
        
        $observaciones = $peticion['notadedebito']['observaciones'];
        
        $notaDeDebito = NotaDeDebito::registrar($fecha, $cliente, 0, $operador, $vendedor);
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
        
        $idCliente = $peticion['cliente']['id'];
        $monto = $peticion['notadecredito']['monto'];
        $fecha = Cleopatra::now();
        
        $cliente = Cliente::searchById($idCliente);
        if(!$cliente){
            return new \Illuminate\Http\JsonResponse(['error'=>"El cliente indicado no existe"], 404);
        }
        
        $cuenta = $cliente->CuentaCorriente;
        if(!$cuenta){
            return new \Illuminate\Http\JsonResponse(['error'=>"El cliente no tiene una cuenta corriente"], 404);
        }
        
        $observaciones = $peticion['notadecredito']['observaciones'];
        
        $notaDeCredito = NotaDeCredito::registrar($fecha, $cliente, 0, $operador, $vendedor);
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
        
        $comprobante = Comprobante::__searchById($presupuesto->comprobante__id);
        
        return new \Illuminate\Http\JsonResponse(['factura'=>$comprobante], 200);
    }
}


