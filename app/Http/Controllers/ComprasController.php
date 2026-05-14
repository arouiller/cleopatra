<?php
namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;
use App\Model\Cleopatra;
use App\Model\Deposito;
use App\Model\Articulo;
use App\Model\Factura;
use App\Model\Marca;
use App\Model\Catalogo;
use App\Model\ListaDePrecio;
use App\Model\Proveedor;
use App\Model\Compra;
use App\Model\Local;
use App\Model\Usuario;
use App\Model\TipoDeIVA;
use App\Model\MedioDePago;

use App\Model\Atributo;
use App\Model\ValorAtributo;

class ComprasController extends Controller
{
    
    public function comprarMercaderia(Request $request){

        $mensaje = "";
        $error = false;
        
        $peticion = $this->getPeticion($request);
        $compra = $peticion['compra'];
        
        $actacte = $peticion['actacte'];
        
        /*Buscamos el deposito origen*/
        $deposito_in = $compra['deposito'];
        $deposito_id = $deposito_in['id'];
        $deposito = Deposito::searchById($deposito_id);
        if(!$deposito){
            $error = true;
            $mensaje = 'No se encontro el deposito indicado';
        }
        
        if($actacte){
            /*Buscamos el proveedor*/
            $proveedor_in = $compra['proveedor'];
            $proveedor_id = $proveedor_in['id'];
            $proveedor = Proveedor::searchById($proveedor_id);
            if(!$proveedor){
                $error = true;
                $mensaje = 'No se encontro el proveedor';
            }
        }else{
            $proveedor = Proveedor::getProveedorPorDefecto();
        }
        
        /*Buscamos la lista de precios de costo*/
        $listacosto_in = $compra['listaDePreciosCosto'];
        $listacosto_id = $listacosto_in['id'];
        $listacosto = ListaDePrecio::searchById($listacosto_id); 
        if(!$listacosto){
            $error = true;
            $mensaje = 'No se encontro la lista de precios de costo';
        }
        
        /*Buscamos la lista de precios*/
        $listafinal_in = $compra['listaDePrecioFinal'];
        $listafinal_id = $listafinal_in['id'];
        $listafinal = ListaDePrecio::searchById($listafinal_id);
        if(!$listafinal){
            $error = true;
            $mensaje = 'No se encontro la lista de precios final';
        }
        
        /*Buscamos el local*/
        $local_in = $peticion['local'];
        $local_id = $local_in['id'];
        $local = Local::searchById($local_id);
        if(!$local){
            $error = true;
            $mensaje = 'No se encontro el local';
        }
        
        /*Buscamos el operador*/
        $operador = Usuario::getByName($peticion['operador']['nombre']);
        $vendedor = $operador;
        if (!$operador){
            return new \Illuminate\Http\JsonResponse(['error'=>'El usuario indicado noe existe'], 404);
        }
        
        $fecha = Cleopatra::now();
        
        /*Procesamos los renglones*/
        $renglones_in = $compra['renglones'];
        
        /*Generamos la compra*/
        $compra = Compra::registrar($local, $operador, $vendedor, $proveedor, $fecha);
        
        $iva = TipoDeIVA::searchById(7);
        /*Generamos la factura*/
        $puntoDeVenta = $local->getPuntoDeVenta();
        $factura = Factura::registrar($fecha, $iva, $proveedor, $operador, $vendedor, $local, $puntoDeVenta);
        
        $total = 0;
        
        $aProcesar = array();
        foreach($renglones_in as $renglon){
            $articulo_in = $renglon['articulo'];

            $data = new \stdClass();
            $data->controlarstock = 'YES';
            $data->fraccionado = ($articulo_in['fraccionado'] == TRUE ? 'YES' : 'NO');
            $data->codigo = strtoupper($articulo_in['codigo']);
            $data->nombre = strtoupper($articulo_in['nombre']);
            $marca = Marca::searchById($articulo_in['marca']['id']);
            $data->marca = $marca;
            $data->catalogo = Catalogo::searchById($articulo_in['catalogo']['id']);
            
            $articulo = Articulo::searchByCodigo($data->codigo);
            if(!$articulo){
                $articulo = Articulo::registrar($data);
            }else{
                $articulo = $articulo->modificar($data);
            }
            
            /*Registramos el precio en la lista de costo*/
            $precioCosto = $renglon['precioCosto'];
            $listacosto->cambiarPrecioArticulo($articulo, $precioCosto);
            
            /*Registramos el precio en la lista de precios finales*/
            $precioFinal = $renglon['precioFinal'];
            $listafinal->cambiarPrecioArticulo($articulo, $precioFinal);
            
            /*Realizamos la recepcion de los productos en el deposito*/
            $cantidad = $renglon['cantidad'];
            $deposito->recibirMercaderia($articulo, $fecha, $cantidad);

            /*Agregamos el renglon a la compra*/
            $compra->addRenglon($articulo, $cantidad);
            $factura->addRenglon($articulo, $cantidad, $precioCosto, $data->nombre);
            
            $total += $cantidad * $precioCosto;
        }
        
        $fecha_vencimiento = Cleopatra::getFechaVencimiento($fecha);
        $factura->setFechaVencimiento($fecha_vencimiento);
        $factura->setUltimaRevision($fecha_vencimiento);
        
        /*Asociar la factura a la compra*/
        $compra->asociarComprobante($factura);

        /*Asociar la factura a la cta cte del vendedor*/
        if($actacte){
            $factura->pagar(MedioDePago::getCuentaCorriente(), $total);
            $proveedor->CuentaCorriente->asociarComprobante($factura, $total);
        }else{
            $factura->pagar(MedioDePago::getCuentaCorriente(), 0);
            $proveedor->CuentaCorriente->asociarComprobante($factura, 0);
        }
        
        return new \Illuminate\Http\JsonResponse(['resultado'=>'OK'], 200);
    }
}


