<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Articulo;
use App\Model\Catalogo;
use App\Model\Marca;
use App\Model\ListaDePrecio;

class ArticulosController extends Controller
{
    public function cambiarAPrecioDolar(Request $request){
        $peticion = $this->getPeticion($request);
        $id = strtoupper($peticion['articulo']['id']);

        $preciodolar = 'NO';
        if(array_key_exists('preciodolar', $peticion['articulo'])){
            if($peticion['articulo']['preciodolar'] == 'YES'){
                $preciodolar = 'YES';
            }else{
                $preciodolar = 'NO';
            }
        }else{
            return new \Illuminate\Http\JsonResponse(['error'=>'Se esperaba el parametro precio dolar y no fue encontrado'], 404);
        }
        
        $articulo = Articulo::searchById($id);
        
        if(!$articulo){
            return new \Illuminate\Http\JsonResponse(['error'=>'El articulo indicado no existe'], 404);
        }
        
        try{
            $data = new \stdClass;
            $data->preciodolar = $preciodolar;

            $articulo = $articulo->modificar($data);
            
        }catch(\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['articulo'=>$articulo], 200);
    }

    public function listar(Request $request){
        $error = false;
        
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        if(array_key_exists('nombre', $peticion)){
            $nombre = trim(preg_replace('/\s+/', ' ',$peticion['nombre']));
            $data->nombre = explode(' ', $nombre);
        }
        
        if(array_key_exists('codigo', $peticion)){
            $data->codigo = strtoupper($peticion['codigo']);
        }
        
        if(array_key_exists('catalogo', $peticion) && array_key_exists('id', $peticion['catalogo'])){
            $data->catalogo_id = $peticion['catalogo']['id'];
        }
        
        if(array_key_exists('marca', $peticion) && array_key_exists('id', $peticion['marca'])){
            $data->marca_id = $peticion['marca']['id'];
        }
        
        if(array_key_exists('afectastock', $peticion) && $peticion['afectastock'] == 'YES'){
            $data->afectastock = 'YES';
        }
        
        if(array_key_exists('preciodolar', $peticion)){
            if($peticion['preciodolar'] == 'YES'){
                $data->preciodolar = 'YES';
            }
            
            if($peticion['preciodolar'] == 'NO'){
                $data->preciodolar = 'NO';
            }
        }
        
        $articulos = Articulo::searchByData($data);
        return new \Illuminate\Http\JsonResponse(['articulos'=>$articulos]);
    }
    
    public function modificar(Request $request){
        $peticion = $this->getPeticion($request);
        $id = strtoupper($peticion['articulo']['id']);
        $codigo = trim(strtoupper($peticion['articulo']['codigo']));
        $nombre = trim(strtoupper($peticion['articulo']['nombre']));
        
        if($codigo == '' || $nombre == ''){
            return new \Illuminate\Http\JsonResponse(['error'=>'El codigo y el nombre no pueden estar vacios'], 404);
        }
        
        $controlarStock = 'YES';
        $fraccionado = 'YES';
        $preciodolar = 'NO';
        if(array_key_exists('controlastock', $peticion['articulo'])){
            if($peticion['articulo']['controlastock'] == 'YES'){
                $controlarStock = 'YES';
            }else{
                $controlarStock = 'NO';
            }
        }

        if(array_key_exists('preciodolar', $peticion['articulo'])){
            if($peticion['articulo']['preciodolar'] == 'YES'){
                $preciodolar = 'YES';
            }else{
                $preciodolar = 'NO';
            }
        }
        
        if(array_key_exists('fraccionado', $peticion['articulo'])){
            if($peticion['articulo']['fraccionado'] == 'YES'){
                $fraccionado = 'YES';
            }else{
                $fraccionado = 'NO';
            }
        }
        
        $articulo = Articulo::searchById($id);
        
        if(!$articulo){
            return new \Illuminate\Http\JsonResponse(['error'=>'El articulo indicado no existe'], 404);
        }
        
        $catalogo = null;
        if( array_key_exists('catalogo', $peticion['articulo']) && array_key_exists('id', $peticion['articulo']['catalogo'])){
            $id = $peticion['articulo']['catalogo']['id'];
            $catalogo  = Catalogo::searchById($id);
        }else{
            $catalogo = Catalogo::getDefault();
        }
        
        $marca = null;
        if( array_key_exists('marca', $peticion['articulo']) && array_key_exists('id', $peticion['articulo']['marca'])){
            $id = $peticion['articulo']['marca']['id'];
            $marca  = Marca::searchById($id);
        }else{
            $marca = Marca::getDefault();
        }
        
        try{
            $data = new \stdClass;
            $data->controlarstock = $controlarStock;
            $data->fraccionado = $fraccionado;
            $data->preciodolar = $preciodolar;
            $data->codigo = $codigo;
            $data->nombre = $nombre;
            $data->catalogo = $catalogo;
            $data->marca = $marca;
            
            
            $articulo = $articulo->modificar($data);
            
        }catch(\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['articulo'=>$articulo], 200);
    }
    
    public function registrar(Request $request){
        $peticion = $this->getPeticion($request);
        $codigo = trim(strtoupper($peticion['articulo']['codigo']));
        $nombre = trim(strtoupper($peticion['articulo']['nombre']));
        
        if($codigo == '' || $nombre == ''){
            return new \Illuminate\Http\JsonResponse(['error'=>'El codigo y el nombre no pueden estar vacios'], 404);
        }
        
        $controlarStock = 'YES';
        $fraccionado = 'YES';
        $preciodolar = 'NO';
        if(array_key_exists('controlastock', $peticion['articulo'])){
            if($peticion['articulo']['controlastock'] == 'YES'){
                $controlarStock = 'YES';
            }else{
                $controlarStock = 'NO';
            }
        }
        
        if(array_key_exists('preciodolar', $peticion['articulo'])){
            if($peticion['articulo']['preciodolar'] == 'YES'){
                $preciodolar = 'YES';
            }else{
                $preciodolar = 'NO';
            }
        }
        
        if(array_key_exists('fraccionado', $peticion['articulo'])){
            if($peticion['articulo']['fraccionado'] == 'YES'){
                $fraccionado = 'YES';
            }else{
                $fraccionado = 'NO';
            }
        }
        
        $catalogo = null;
        if( array_key_exists('catalogo', $peticion['articulo']) && array_key_exists('id', $peticion['articulo']['catalogo'])){
            $id = $peticion['articulo']['catalogo']['id'];
            $catalogo  = Catalogo::searchById($id);
        }else{
            $catalogo = Catalogo::getDefault();
        }
        
        $marca = null;
        if( array_key_exists('marca', $peticion['articulo']) && array_key_exists('id', $peticion['articulo']['marca'])){
            $id = $peticion['articulo']['marca']['id'];
            $marca  = Marca::searchById($id);
        }else{
            $marca = Marca::getDefault();
        }
        
        $data = new \stdClass();
        $data->controlarstock = $controlarStock;
        $data->fraccionado = $fraccionado;
        $data->codigo = $codigo;
        $data->nombre = $nombre;
        $data->catalogo = $catalogo;
        $data->marca = $marca;
        $data->preciodolar = $preciodolar;
        
        try{
            $nuevoArticulo = Articulo::registrar($data);
        }catch(\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
        return new \Illuminate\Http\JsonResponse(['articulo'=>$nuevoArticulo], 200);
    }
}


