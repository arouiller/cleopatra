<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Marca;

class MarcasController extends Controller
{

    public function listar(Request $request){
        $error = false;
        
        $peticion = $this->getPeticion($request);
        
        $filtro = new \stdClass();
        if(array_key_exists('nombre', $peticion)){
            $filtro->nombre = $peticion['nombre'];
        }
        
        $marcas = Marca::searchByData($filtro);
        
        return new \Illuminate\Http\JsonResponse(['marcas'=>$marcas]);
    }
    
    public function registrar(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['marca']['nombre']);
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $marca = Marca::registrar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['marca'=>$marca], 200);
    }
    
    public function cambiarNombre(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['marca']['nombre']);
        $id = strtoupper($peticion['marca']['id']);
        
        $marca = Marca::searchById($id);
        if(!$marca){
            return new \Illuminate\Http\JsonResponse(['error'=>'No existe una marca con el id indicado'], 404);
        }
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $marca = $marca->modificar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['marca'=>$marca], 200);
    }
}


