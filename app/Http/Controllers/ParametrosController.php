<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\ListaDePrecio;
use App\Model\Parametro;
use App\Model\Cleopatra;


class ParametrosController extends Controller
{
    public function getCotizacionDolar(Request $request){        
        $cotizacion = Cleopatra::getCotizacionDolar();
        return new \Illuminate\Http\JsonResponse(['cotizacion_dolar'=>$cotizacion]);
    }
    
    public function cambiarCotizacionDolar(Request $request){
        $peticion = $this->getPeticion($request);

        if(!array_key_exists('cotizacion', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'Los parametros recibidos no son validos'], 404);
        }
        
        $parametro = Parametro::searchById('COTIZACION_DOLAR');
        
        $aux = new \stdClass();
        $aux->valor_number = floatval($peticion['cotizacion']);
        
        $parametro->modificar($aux);
        
        ListaDePrecio::cambioPrecioDolar($aux->valor_number);
        
        return new \Illuminate\Http\JsonResponse(['cotizacion_dolar'=>$parametro->valor_number]);
    }
    
    
    public function guardar(Request $request){
        $error = false;
        $mensaje = '';
        $peticion = $this->getPeticion($request);
        
        
        
        if(!array_key_exists('parametros', $peticion)){
            return new \Illuminate\Http\JsonResponse(['error'=>'Los parametros recibidos no son validos'], 404);
        }
        
        $parametros_in = $peticion['parametros'];
        $parametros_a_procesar = [];
        foreach($parametros_in as $parametro){
            $par = Parametro::searchById($parametro['variable']);
            if(!$par){
                $error = true;
                $mensaje = '||El parametro ' . $parametro['variable']. ' no existe';
            }else{
                $data = new \stdClass();
                $data->tipo = $parametro['tipo'];
                $data->valor_integer = $parametro['valor_integer'];
                $data->valor_number = $parametro['valor_number'];
                $data->valor_string = $parametro['valor_string'];
                $parametros_a_procesar[] = ['parametro'=>$par, 'valores'=>$data];
            }
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        foreach($parametros_a_procesar as $par){
            $par['parametro']->modificar($par['valores']);
        }
        
        $parametros = Parametro::searchByData();
        return new \Illuminate\Http\JsonResponse(['respuesta'=>$parametros]);
    }

    public function get(){
        $parametros = Parametro::searchByData();
        return new \Illuminate\Http\JsonResponse(['respuesta'=>$parametros]);
    }
}


