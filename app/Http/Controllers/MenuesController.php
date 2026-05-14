<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\ItemMenu;

class MenuesController extends Controller
{

    public function listar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        
        return new \Illuminate\Http\JsonResponse(['menues'=>ItemMenu::searchByData($data)]);
    }
}


