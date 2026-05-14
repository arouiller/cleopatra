<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Entidad;
use App\Model\Usuario;

class EntidadesController extends Controller
{
    
    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        $entidades = [];

        if(array_key_exists('nombre', $peticion)){
            $aux = $peticion['nombre'];
                $data->nombreapellido = explode(' ', $aux);
                $entidades = Entidad::searchByData($data);
        }

        return new \Illuminate\Http\JsonResponse(['entidades'=>$entidades]);
    }
}


