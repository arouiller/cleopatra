<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;
use App\Model\AFIP\Afip;
use App\Model\Cleopatra;
use App\Model\Empresa;
use App\Model\Local;
use App\Model\NotaDeCredito;
use App\Model\TipoDeIVA;
use App\Model\Articulo;
use App\Model\Venta;
use App\Model\Factura;
use App\Model\Cliente;
use App\Model\MedioDePago;
use App\Model\Comprobante;
use App\Model\Usuario;
use App\Model\Comision;
use App\Model\Empleado;

class VentasController extends Controller
{
    public function getDetalleComisiones(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        if(array_key_exists('fechadesde', $peticion)){
            $fechaDesde = $peticion['fechadesde'];
            $data->fechaDesde = Cleopatra::str2date($fechaDesde, 'd/m/Y')->setTime(0,0,0);
        }
        
        if(array_key_exists('fechahasta', $peticion)){
            $fechaHasta = $peticion['fechahasta'];
            $data->fechaHasta = Cleopatra::str2date($fechaHasta, 'd/m/Y')->setTime(23,59,59);   
        }
        
        if(array_key_exists('vendedor', $peticion) && array_key_exists('id', $peticion['vendedor'])){
            $vendedor = Empleado::findById($peticion['vendedor']['id']);
            if(!$vendedor){
                $mensaje = 'El vendedor indicado no existe';
                $error = true;
            }else{
                $data->vendedor = $vendedor;
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $comisiones = Comision::getComisionesDetalladas($data);
        
        return new \Illuminate\Http\JsonResponse(['comisiones'=>$comisiones]);
        
    }
    
    public function getComisiones(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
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
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $comisiones = Comision::getComisiones($fechaDesde, $fechaHasta);
        foreach($comisiones as $comision){
            $comision->monto = $comision->comision__valor_total;
        }
        
        return new \Illuminate\Http\JsonResponse(['comisiones'=>$comisiones]);
        
    }
    
    public function enviarAAFIP(/*Request $request*/$comprobante_id){
        /*if (!array_key_exists('comprobante_id', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se ha indicado el comprobante'], 404);
        }*/
        
        $comprobante = Comprobante::searchById($comprobante_id);
        
        $empresa = Empresa::getDefault();
        /*$cuit = base_convert($empresa->empresa__cuit, 10, 10);*/
        /*
         *https://github.com/ivanalemunioz/Afip.php/wiki/Facturaciï¿½n-Electrï¿½nica
         * */
        $afip = new Afip(
            array(
                'CUIT' => floatval($empresa->empresa__cuit),
                'production' => false
                /*'cert' => '',*/
                /*'key'=> '',*/
                /*'passphrase'=>''*/
            ));
        /*Tipos de documentos*/
        //$result = $afip->ElectronicBilling->GetDocumentTypes();

        /*Tipos de comprobantes*/
        //$result = $afip->ElectronicBilling->GetVoucherTypes();
        
        /*Conceptos disponibles*/
        //$result = $afip->ElectronicBilling->GetConceptTypes();
        
        /*Tipos de alicuotas disponibles*/
        //$result = $afip->ElectronicBilling->GetAliquotTypes();
        
        /*Tipos de monedas disponibles*/
        //$result = $afip->ElectronicBilling->GetCurrenciesTypes();
        
        /*Tipos de opciones para el comprobantes*/
        //$result = $afip->ElectronicBilling->GetTaxTypes();
        
        //return $result;

        
        $total = $comprobante->comprobante__neto;
        $iva = number_format(21*$total/121, 2);
        $neto = $total - $iva;
        
        $data = array(
            'CantReg' 	=> 1,  // Cantidad de comprobantes a registrar
            'PtoVta' 	=> 1,  // Punto de venta
            'CbteTipo' 	=> 1,  // Tipo de comprobante (ver tipos disponibles)
            'Concepto' 	=> 1,  // Concepto del Comprobante: (1)Productos, (2)Servicios, (3)Productos y Servicios
            'DocTipo' 	=> 80,//99, // Tipo de documento del comprador (99 consumidor final, ver tipos disponibles)
            'DocNro' 	=> floatval(27328462015),  // Nï¿½mero de documento del comprador (0 consumidor final)
            'CbteDesde' 	=> 3,  // Nï¿½mero de comprobante o numero del primer comprobante en caso de ser mas de uno
            'CbteHasta' 	=> 3,  // Nï¿½mero de comprobante o numero del ï¿½ltimo comprobante en caso de ser mas de uno
            'CbteFch' 	=> intval(date('Ymd')), // (Opcional) Fecha del comprobante (yyyymmdd) o fecha actual si es nulo
            'ImpTotal' 	=> $total, // Importe total del comprobante
            'ImpTotConc' 	=> 0,   // Importe neto no gravado
            'ImpNeto' 	=> $neto, // Importe neto gravado
            'ImpOpEx' 	=> 0,   // Importe exento de IVA
            'ImpIVA' 	=> $iva,  //Importe total de IVA
            'ImpTrib' 	=> 0,   //Importe total de tributos
            'MonId' 	=> 'PES', //Tipo de moneda usada en el comprobante (ver tipos disponibles)('PES' para pesos argentinos)
            'MonCotiz' 	=> 1,     // Cotizaciï¿½n de la moneda usada (1 para pesos argentinos)
            'Iva' 		=> array( // (Opcional) Alï¿½cuotas asociadas al comprobante
                array(
                    'Id' 		=> 5, // Id del tipo de IVA (5 para 21%)(ver tipos disponibles)
                    'BaseImp' 	=> $neto, // Base imponible
                    'Importe' 	=> $iva // Importe
                )
            ),
        );
        $res = $afip->ElectronicBilling->CreateNextVoucher($data);
        
        return new \Illuminate\Http\JsonResponse(['error'=>$res], 404);
    }

    public function registrarVenta(Request $request){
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
        
        $deposito = null;
        if($local){
            $deposito  = $local->getDepositoPorDefecto();
            if(!$deposito){
                $error = true;
                $mensaje = "<br>El local no tiene un deposito por defecto";
            }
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
        
        $efectivo = 0;
        if($peticion['efectivo']){
            $efectivo = $peticion['efectivo'];
        }
        
        $debito = 0;
        if($peticion['debito']){
            $debito = $peticion['debito'];
        }
        
        $credito = 0;
        if($peticion['credito']){
            $credito = $peticion['credito'];
        }
        
        $cuentacorriente = 0;
        
        if($peticion['cuentacorriente']){
            $cuentacorriente = $peticion['cuentacorriente'];
            if(!array_key_exists('cliente', $peticion) || !array_key_exists('codigo', $peticion['cliente'])){
                $error = true;
                $mensaje .= "<br>Los pagos a cuenta corriente deben tener asociado un cliente.";
            }
        }
        
        $cliente = null;
        $cuentaCliente = null;
        if(array_key_exists('cliente', $peticion) && array_key_exists('codigo', $peticion['cliente'])){
            $idCliente = $peticion['cliente']['codigo'];
            $cliente = Cliente::searchById($idCliente);
            if(!$cliente){
                $error = true;
                $mensaje .= "<br>El cliente indicado no existe";
            }
        }
        
        if($cliente && $cuentacorriente > 0){
            $cuentaCliente = $cliente->CuentaCorriente;
            if(!$cuentaCliente){
                $error = true;
                $mensaje .= "<br>El cliente no tiene una cuenta corriente asociada";
            }else{
                if(!$cuentaCliente->alcanzaElLimite($cuentacorriente)){
                    $error = true;
                    $mensaje .= "<br> El monto a cuenta corriente supera el limite";
                }
            }
        }
        
        $pagos = ($efectivo + $debito + $credito + $cuentacorriente);
        $compras = 0;
        foreach($aProcesar as $aux){
            $compras += $aux['subtotal'];
        }
        $compras = round($compras * (1+$iva->tipo_de_iva__valor), 2);
        
        if($pagos != $compras){
            $error = true;
            $mensaje .= "<br>El monto de las compras y de los pagos es diferente";
        }
        
        $mediosPago = [];
        if($local){
            if($efectivo > 0){
                $medioPago = MedioDePago::getEfectivo();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja en efectivo";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$efectivo, 'caja'=>$caja];
            }
            if($debito > 0){
                $medioPago = MedioDePago::getTarjetaDeDebito();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para tarjetas de debito";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$debito, 'caja'=>$caja];
            }
            if($credito > 0){
                $medioPago = MedioDePago::getTarjetaDeCredito();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para tarjetas de credito";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$credito, 'caja'=>$caja];
            }
            if($cuentacorriente > 0){
                $medioPago = MedioDePago::getCuentaCorriente();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para cuenta corriente";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$cuentacorriente, 'caja'=>$caja];
            }
        }
        
        /*Validamos las existencias*/
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            if(!$deposito->hayExistencia($articulo, $cantidad)){
                $error = true;
                $mensaje .= '<br>No hay suficiente cantidad del articulo '. $articulo->articulo__codigo;
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        
        /*1. Registrar la venta*/
        $venta = Venta::registrar($local, $operador, $vendedor, $cliente, $fecha);
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $venta->addRenglon($articulo, $cantidad);
        }
        
        /*2. Registrar la factura*/
        $factura = Factura::registrar($fecha, $iva, $cliente, $operador, $vendedor, $local, $local->getPuntoDeVenta());
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $descripcion = $renglon['descripcion'];
            $precioUnitario = $renglon['preciounitario'];
            $factura->addRenglon($articulo, $cantidad, $precioUnitario, $descripcion);
        }
        $fecha_vencimiento = Cleopatra::getFechaVencimiento($fecha);
        $factura->setFechaVencimiento($fecha_vencimiento);
        $factura->setUltimaRevision($fecha_vencimiento);
        
        /*Asociar la factura a la venta*/
        $venta->asociarComprobante($factura);
        
        /*3. Registrar los medios de pago*/
        foreach($mediosPago as $medioPago){
            $factura->pagar($medioPago['medio'], $medioPago['monto']);
        }
        
        /*4. Registrar los movimientos de caja*/
        foreach($mediosPago as $medioPago){
            $caja = $medioPago['caja'];
            $monto = $medioPago['monto'];
            $caja->recibirPago($factura, $monto, $fecha);
        }
        
        /*4. Si corresponde asociar la factura a la cuenta corriente del cliente (recalcular)*/
        if($cuentacorriente > 0){
            $cliente->CuentaCorriente->asociarComprobante($factura, $cuentacorriente);
        }
        
        /*6. Afectar las existencias asociadas al deposito del local*/
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $deposito->retirarExistenciasPorVenta($articulo, $fecha, $cantidad);
        }
        /*7. Registrar las comisiones*/
        $comision = Comision::generarComision($venta, $vendedor);
        /**/
        
        $comprobante = Comprobante::searchById($factura->comprobante__id);
        
        /*$resultado = $this->enviarAAFIP($comprobante->comprobante__id);
        return new \Illuminate\Http\JsonResponse(['error'=>$resultado], 404);*/
        
        return new \Illuminate\Http\JsonResponse(['factura'=>$comprobante], 200);
    }
    
    public function registrarDevolucion(Request $request){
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
        
        $deposito = null;
        if($local){
            $deposito  = $local->getDepositoPorDefecto();
            if(!$deposito){
                $error = true;
                $mensaje = "<br>El local no tiene un deposito por defecto";
            }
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
        
        $efectivo = 0;
        if($peticion['efectivo']){
            $efectivo = $peticion['efectivo'];
        }

        $cuentacorriente = 0;
        if($peticion['cuentacorriente']){
            $cuentacorriente = $peticion['cuentacorriente'];
            if(!array_key_exists('cliente', $peticion) || !array_key_exists('codigo', $peticion['cliente'])){
                $error = true;
                $mensaje .= "<br>Los pagos a cuenta corriente deben tener asociado un cliente.";
            }
        }
        
        $cliente = null;
        $cuentaCliente = null;
        if(array_key_exists('cliente', $peticion) && array_key_exists('codigo', $peticion['cliente'])){
            $idCliente = $peticion['cliente']['codigo'];
            $cliente = Cliente::searchById($idCliente);
            if(!$cliente){
                $error = true;
                $mensaje .= "<br>El cliente indicado no existe";
            }
        }
        
        if($cliente && $cuentacorriente > 0){
            $cuentaCliente = $cliente->CuentaCorriente;
            if(!$cuentaCliente){
                $error = true;
                $mensaje .= "<br>El cliente no tiene una cuenta corriente asociada";
            }
        }
        
        $pagos = ($efectivo + $cuentacorriente);
        $compras = 0;
        foreach($aProcesar as $aux){
            $compras += $aux['subtotal'];
        }
        $compras = round($compras * (1+$iva->tipo_de_iva__valor), 2);
        
        if($pagos != $compras){
            $error = true;
            $mensaje .= "<br>El monto de las devoluciones y el monto es diferente";
        }
        
        $mediosPago = [];
        if($local){
            if($efectivo > 0){
                $medioPago = MedioDePago::getEfectivo();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja en efectivo";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$efectivo, 'caja'=>$caja];
            }
            
            if($cuentacorriente > 0){
                $medioPago = MedioDePago::getCuentaCorriente();
                $caja = $local->getCaja($medioPago);
                if(!$caja){
                    $error = true;
                    $mensaje .= "<br>El local no dispone de caja para cuenta corriente";
                }
                $mediosPago[] = ['medio'=>$medioPago, 'monto'=>$cuentacorriente, 'caja'=>$caja];
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        
        /*1. Registrar la devolucion*/
        $devolucion = Venta::registrarDevolucion($local, $operador, $vendedor, $cliente, $fecha);
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $devolucion->addRenglon($articulo, $cantidad);
        }
        
        /*2. Registrar la nota de credito*/
        $notaDeCredito = NotaDeCredito::registrar($fecha, $cliente, 0, $operador, $vendedor);
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $descripcion = $renglon['descripcion'];
            $precioUnitario = $renglon['preciounitario'];
            $notaDeCredito->addRenglon($articulo, $cantidad, $precioUnitario, $descripcion);
        }
        
        /*Asociar la factura a la venta*/
        $devolucion->asociarComprobante($notaDeCredito);
        
        /*3. Registrar los medios de pago*/
        foreach($mediosPago as $medioPago){
            $notaDeCredito->pagar($medioPago['medio'], $medioPago['monto']);
        }
        
        /*4. Registrar los movimientos de caja*/
        foreach($mediosPago as $medioPago){
            $caja = $medioPago['caja'];
            $monto = -$medioPago['monto'];
            $caja->recibirPago($devolucion, $monto, $fecha);
        }
        
        /*4. Si corresponde asociar la factura a la cuenta corriente del cliente (recalcular)*/
        if($cuentacorriente > 0){
            $cliente->CuentaCorriente->asociarComprobante($notaDeCredito, $cuentacorriente);
        }
        
        /*6. Afectar las existencias asociadas al deposito del local*/
        foreach($aProcesar as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $deposito->recibirExistenciasPorDevolucion($articulo, $fecha, $cantidad);
        }
        /**/
        
        $comprobante = Comprobante::searchById($notaDeCredito->comprobante__id);
        
        return new \Illuminate\Http\JsonResponse(['factura'=>$comprobante], 200);
    }
    
    public function resumenAnual(Request $request){
        $resultado = Venta::getVentasAnuales();
        return new \Illuminate\Http\JsonResponse(['resultado'=>$resultado], 200);
    }
    
    public function resumenMensual(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        $anio = $peticion['anio'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el aÃ±o";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $resultado = Venta::getVentasMensuales($anio);
        return new \Illuminate\Http\JsonResponse(['resultado'=>$resultado], 200);
    }
    
    public function resumenDiario(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        $anio = $peticion['anio'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el aÃ±o";
        }
        
        $mes = $peticion['mes'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el mes";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $resultado = Venta::getVentasDiarias($anio, $mes);
        return new \Illuminate\Http\JsonResponse(['resultado'=>$resultado], 200);
    }
    
    public function resumenDeDia(Request $request){
        $error = false;
        $mensaje = "";
        $peticion = $this->getPeticion($request);
        $anio = $peticion['anio'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el aÃ±o";
        }
        
        $mes = $peticion['mes'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el mes";
        }
        
        $dia = $peticion['dia'];
        if(!$anio){
            $error = true;
            $mensaje = "<br>No ha indicado el dia";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $resultado = Venta::getVentasEnDia($anio, $mes, $dia);
        return new \Illuminate\Http\JsonResponse(['resultado'=>$resultado], 200);
    }

}


