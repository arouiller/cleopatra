<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cleopatra;
use App\Model\Deposito;
use App\Model\Articulo;
use App\Model\Catalogo;
use App\Model\Local;

class DepositosController extends Controller
{

    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        if(array_key_exists('local', $peticion) && array_key_exists('id', $peticion['local'])){
            $idLocal = $peticion['local']['id'];
            $data->local_id = $idLocal;
        }
        
        $locales = [];
        
        $result = Deposito::searchByData($data);
        
        foreach($result as $local){
            if($local->principal){
                array_unshift($locales, $local);
            }else{
                array_push($locales, $local);
            }
        }
        
        return new \Illuminate\Http\JsonResponse(['depositos'=>$locales]);
    }
    
    public function registrar(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['deposito']['nombre']);
        $principal = $peticion['deposito']['principal'];
        if(!array_key_exists('local', $peticion) || !array_key_exists('id', $peticion['local'])){
            return new \Illuminate\Http\JsonResponse(['error'=>'No esta indicado el local'], 404);
        }
        
        $local_entidad = Local::searchById($peticion['local']['id']);
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $data->local = $local_entidad;
            $data->principal = $principal;
            $deposito = Deposito::registrar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['deposito'=>$deposito], 200);
    }
    
    public function cambiarNombre(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['deposito']['nombre']);
        $principal = $peticion['deposito']['principal'];
        $id = strtoupper($peticion['deposito']['id']);
        
        $deposito = Deposito::searchById($id);
        if(!$deposito){
            return new \Illuminate\Http\JsonResponse(['error'=>'No existe un deposito con el id indicado'], 404);
        }
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $data->principal = $principal;
            $deposito = $deposito->modificar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['deposito'=>$deposito], 200);
    }
    
    public function recibirMercaderia(Request $request){
        $mensaje = "";
        $error = false;
        
        $peticion = $this->getPeticion($request);
        $codigoDeposito = strtoupper($peticion['deposito']['codigo']);
        
        $deposito = Deposito::searchById($codigoDeposito);
        if(!$deposito){
            $error = true;
            $mensaje = '<br>El deposito indicado no es el correcto';
        }
        
        $renglonesRecepcion = $peticion['recepcion'];
        $renglonesProceados = [];
        foreach($renglonesRecepcion as $renglon){
            $errorRenglon = false;
            $codigo = $renglon['codigoarticulo'];
            $cantidad = $renglon['cantidad'];
            $articuloNuevo = array_key_exists('articulonuevo', $renglon);
            
            $data = new \stdClass();
            $data->codigo  = $codigo;
            $articulo = Articulo::searchByData($data)->first();
            if(!$articuloNuevo && !$articulo){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>El codigo de articulo ' . $codigo. ' no es valido';
            }
            
            if($articuloNuevo){
                $articulo = Articulo::searchByData($data)->first();
                if($articulo){
                    $error = true;
                    $errorRenglon = true;
                    $mensaje = '<br>Ya existe un articulo con el codigo' . $codigo;
                }
            }
            
            if (!is_numeric($cantidad)){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>La cantidad indicada para el articulo ' . $codigo. ' no es valida';
            }
            
            if(!$errorRenglon){
                $aux = [];
                $aux['cantidad'] = $cantidad;
                if(!$articuloNuevo){
                    $aux['nuevo'] = FALSE;
                    $aux['articulo'] = $articulo;
                }else{
                    $aux['nuevo'] = TRUE;
                    $aux['codigoarticulo'] = strtoupper($renglon['codigoarticulo']);
                    $aux['nombrearticulo'] = strtoupper($renglon['articulonombre']);
                }
                $renglonesProcesados[] = $aux;
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        foreach($renglonesProcesados as $renglon){
            if($renglon['nuevo']){
                $codigo = $renglon['codigoarticulo'];
                $nombre = $renglon['nombrearticulo'];
                $data = new \stdClass();
                $data->codigo = $codigo;
                $data->nombre = $nombre;
                $data->controlarstock = 'YES';
                $data->fraccionado = 'YES';
                $data->catalogo = Catalogo::getDefault();
                $articulo = Articulo::registrar($data);
            }else{
                $articulo = $renglon['articulo'];
            }
            $cantidad = $renglon['cantidad'];
            $deposito->recibirMercaderia($articulo, $fecha, $cantidad);
        }
        return new \Illuminate\Http\JsonResponse(['recepcion'=>'OK'], 200);
    }
    
    public function transferirADeposito(Request $request){
        $mensaje = "";
        $error = false;
        
        $peticion = $this->getPeticion($request);
        $codigoDepositoOrigen = strtoupper($peticion['depositoorigen']['codigo']);
        $codigoDepositoDestino = strtoupper($peticion['depositodestino']['codigo']);
        
        if($codigoDepositoDestino == $codigoDepositoOrigen){
            return new \Illuminate\Http\JsonResponse(['error'=>'El deposito origen y el deposito destino no pueden ser iguales'], 404);
        }
        
        $depositoOrigen = Deposito::searchById($codigoDepositoOrigen);
        if(!$depositoOrigen){
            $error = true;
            $mensaje = '<br>El deposito origen no es el correcto';
        }
        
        $depositoDestino = Deposito::searchById($codigoDepositoDestino);
        if(!$depositoDestino){
            $error = true;
            $mensaje = '<br>El deposito destino no es el correcto';
        }
        
        $renglonesRecepcion = $peticion['transferencia'];
        $renglonesProceados = [];
        foreach($renglonesRecepcion as $renglon){
            $errorRenglon = false;
            $codigo = $renglon['codigoarticulo'];
            $cantidad = $renglon['cantidad'];
            
            $data = new \stdClass();
            $data->codigo = $codigo;
            $articulo = Articulo::searchByData($data)->first();
            if(!$articulo){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>El codigo de articulo ' . $codigo. ' no es valido';
            }
            
            if (!is_numeric($cantidad)){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>La cantidad indicada para el articulo ' . $codigo. ' no es valida';
            }
            
            if(!$errorRenglon){
                $aux = [];
                $aux['cantidad'] = $cantidad;
                $aux['articulo'] = $articulo;
                $renglonesProcesados[] = $aux;
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        foreach($renglonesProcesados as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $depositoOrigen->retirarExistenciaPorTransferencia($articulo, $fecha, $cantidad, $depositoDestino);
        }
        return new \Illuminate\Http\JsonResponse(['transferencia'=>'OK'], 200);
    }
    
    public function ajustarStock(Request $request){
        $mensaje = "";
        $error = false;
        
        $peticion = $this->getPeticion($request);
        $codigoDeposito = strtoupper($peticion['deposito']['codigo']);
        
        $deposito = Deposito::searchById($codigoDeposito);
        if(!$deposito){
            $error = true;
            $mensaje = '<br>El deposito indicado no es el correcto';
        }
        
        $renglonesRecepcion = $peticion['recepcion'];
        $renglonesProceados = [];
        foreach($renglonesRecepcion as $renglon){
            $errorRenglon = false;
            $codigo = $renglon['codigoarticulo'];
            $cantidad = $renglon['cantidad'];
            
            $data = new \stdClass();
            $data->codigo  = $codigo;
            $articulo = Articulo::searchByData($data)->first();
            if(!$articulo){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>El codigo de articulo ' . $codigo. ' no es valido';
            }
            
            if (!is_numeric($cantidad)){
                $error = true;
                $errorRenglon = true;
                $mensaje = '<br>La cantidad indicada para el articulo ' . $codigo. ' no es valida';
            }
            
            if(!$errorRenglon){
                $aux = [];
                $aux['cantidad'] = $cantidad;
                $aux['articulo'] = $articulo;
                $renglonesProcesados[] = $aux;
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $fecha = Cleopatra::now();
        foreach($renglonesProcesados as $renglon){
            $articulo = $renglon['articulo'];
            $cantidad = $renglon['cantidad'];
            $deposito->ajustar($articulo, $fecha, $cantidad);
        }
        return new \Illuminate\Http\JsonResponse(['ajuste'=>'OK'], 200);
    }
}


