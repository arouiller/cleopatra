<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\ListaDePrecio;
use App\Model\Articulo;

class ListasDePreciosController extends Controller
{

    public function listar(Request $request){
        return new \Illuminate\Http\JsonResponse(['listasdeprecios'=>ListaDePrecio::searchByData()]);
    }
    
    public function registrar(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['listadeprecio']['nombre']);
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $data->tipo = 'PRECIOS';
            $data->por_defecto = 'NO';
            $lista = ListaDePrecio::registrar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['listadeprecio'=>$lista], 200);
    }
    
    public function cambiarNombre(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['listadeprecio']['nombre']);
        $id = strtoupper($peticion['listadeprecio']['id']);
        
        $lista = ListaDePrecio::searchById($id);
        if(!$lista){
            return new \Illuminate\Http\JsonResponse(['error'=>'No existe una lista con el id indicado'], 404);
        }
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $lista = $lista->modificar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['listadeprecio'=>$lista], 200);
    }
    
    public function cambiarPrecios(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        $idLista = strtoupper($peticion['listadeprecio']['codigo']);
        $lista = ListaDePrecio::searchById($idLista);
        if(!$lista){
            $error = true;
            $mensaje = '<br>La lista de precios indicada no es el correcta';
        }
        
        $cambiosprecio = $peticion['articulos'];
        $procesar = [];
        
        foreach($cambiosprecio as $cambioprecio){
            $codigo = $cambioprecio['codigo'];
            $precio = $cambioprecio['precio'];
            $data = new \stdClass();
            $data->codigo = $codigo;
            $articulo = Articulo::searchByData($data, FALSE)->first();
            if(!$articulo){
                $error = true;
                $mensaje = '<br>El articulo ' . $codigo.' no existe';
            }
            $procesar[] = ['articulo'=>$articulo, 'codigo'=>$codigo, 'precio'=>$precio];
            
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        foreach($procesar as $renglon){
            $lista->cambiarPrecioArticulo($renglon['articulo'], $renglon['precio']);
        }
        
        return new \Illuminate\Http\JsonResponse(['resultado'=>'OK'], 200);
        
    }
}


