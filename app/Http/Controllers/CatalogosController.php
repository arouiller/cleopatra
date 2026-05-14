<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Catalogo;

class CatalogosController extends Controller
{

    public function listar(Request $request){
        $error = false;
        
        $peticion = $this->getPeticion($request);
        
        $filtro = new \stdClass();
        if(array_key_exists('nombre', $peticion)){
            $filtro->nombre = $peticion['nombre'];
        }
        
        $catalogos = Catalogo::searchByData($filtro);
        
        return new \Illuminate\Http\JsonResponse(['catalogos'=>$catalogos]);
    }
    
    public function registrar(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['catalogo']['nombre']);
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $catalogo = Catalogo::registrar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['catalogo'=>$catalogo], 200);
    }
    
    public function cambiarNombre(Request $request){
        $error = false;
        $peticion = $this->getPeticion($request);
        $nombre = strtoupper($peticion['catalogo']['nombre']);
        $id = strtoupper($peticion['catalogo']['id']);
        
        $catalogo = Catalogo::searchById($id);
        if(!$catalogo){
            return new \Illuminate\Http\JsonResponse(['error'=>'No existe un catalogo con el id indicado'], 404);
        }
        
        try{
            $data = new \stdClass();
            $data->nombre = $nombre;
            $catalogo = $catalogo->modificar($data);
        }catch (\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['catalogo'=>$catalogo], 200);
    }
}


