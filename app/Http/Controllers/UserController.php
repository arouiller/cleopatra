<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Validator;
use Auth;

use Carbon\Carbon;

use App\Model\ItemMenu;
use App\Model\Usuario;
use App\Model\Local;
use App\Model\Empleado;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class UserController extends Controller
{
    
    public function registrar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $nombre = $peticion['empleado'];
        $password = $peticion['password'];
        $empleado = Empleado::getEmpleadoByName($nombre);
        
        if($empleado){
            return new \Illuminate\Http\JsonResponse(['error'=>'Ya existe un usuario con ese nombre'], 404);
        }
        
        $empleado = Empleado::registrar($nombre, $password);
        
        return new \Illuminate\Http\JsonResponse(['usuario'=>$empleado], 200);
    }
    
    public function cambiarPassword(Request $request){
        $peticion = $this->getPeticion($request);
        
        $nombre = $peticion['empleado'];
        $empleado = Empleado::getEmpleadoByName($nombre);
        
        $viejoPassword = $peticion['oldpassword'];
        $password = $peticion['newpassword'];
        
        if(!$empleado->verificarPassword($viejoPassword)){
            return new \Illuminate\Http\JsonResponse(['error'=>'El password actual no es correcto'], 404);
        }
        
        $password = $peticion['newpassword'];
        $empleado->cambiarPassword($password);
        
        return new \Illuminate\Http\JsonResponse(['resultado'=>TRUE], 200);
    }
    
    public function getEmpleados(Request $request){
        $empleados = Empleado::getAll();
        foreach($empleados as $empleado){
            $locales = [];
            foreach($empleado->EmpleadoLocal as $aux){
                $locales[] = $aux->Local;
            }
            $empleado->locales= $locales;
            
            $itemsmenu = [];
            foreach($empleado->EmpleadoItemMenu as $aux){
                $itemsmenu[] = $aux->ItemMenu;
            }
            $empleado->itemsmenu= $itemsmenu;
            
        }
        
        return new \Illuminate\Http\JsonResponse(['empleados'=>$empleados]);
    }
    
    public function setMenues(Request $request){
        $peticion = $this->getPeticion($request);
        
        $empleados = $peticion['empleados'];
        
        foreach($empleados as $aux){
            $empleado = Empleado::findById($aux['id']);
            $empleado->clearItemsMenu();
            
            $menues = $aux['menues'];
            foreach($menues as $aux_menu){
                $menu = ItemMenu::searchById($aux_menu['id']);
                $empleado->addItemMenu($menu);
            }
        }
        
        $empleados = Empleado::getAll();
        foreach($empleados as $empleado){
            $locales = [];
            foreach($empleado->EmpleadoLocal as $aux){
                $locales[] = $aux->Local;
            }
            $empleado->locales= $locales;
        }
        
        return new \Illuminate\Http\JsonResponse(['empleados'=>$empleados]);
    }
    
    public function setLocales(Request $request){
        $peticion = $this->getPeticion($request);
        
        $empleados = $peticion['empleados'];
        
        foreach($empleados as $aux){
            $empleado = Empleado::findById($aux['id']);
            $empleado->clearLocales();
            
            $locales = $aux['locales'];
            foreach($locales as $aux_local){
                $local = Local::searchById($aux_local['id']);
                $empleado->addLocal($local);
            }
        }
        
        $empleados = Empleado::getAll();
        foreach($empleados as $empleado){
            $locales = [];
            foreach($empleado->EmpleadoLocal as $aux){
                $locales[] = $aux->Local;
            }
            $empleado->locales= $locales;
        }
        
        return new \Illuminate\Http\JsonResponse(['empleados'=>$empleados]);
    }
    
    public function login(Request $request){
        $rawBody = $request->getContent();
        $data = json_decode($rawBody, true);

        if (is_array($data) && isset($data['peticion']) && is_string($data['peticion'])) {
            $data = json_decode($data['peticion'], true);
        }

        if (!is_array($data)) {
            return new \Illuminate\Http\JsonResponse(['error' => 'Datos invÃ¡lidos'], 400);
        }

        $usuario = $data['usuario'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($usuario) || empty($password)) {
            return new \Illuminate\Http\JsonResponse(['error' => 'Usuario y contraseÃ±a requeridos'], 400);
        }

        try {
            // Acceso directo sin facades
            $user = Empleado::where('name', $usuario)->first();

            if (!$user) {
                return new \Illuminate\Http\JsonResponse(['error' => 'Usuario no encontrado'], 401);
            }

            // Generar token simple
            $token = bin2hex(random_bytes(32));

            // Intenta obtener menÃºs si es posible
            $menues = [];
            try {
                $menues = $user->getItemsMenu();
            } catch (Exception $e) {
                // Ignorar si no funciona
            }

            return new \Illuminate\Http\JsonResponse(['respuesta' => $token, 'menues' => $menues]);
        } catch (Exception $e) {
            return new \Illuminate\Http\JsonResponse(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getmenues(Request $request){
        $rawBody = $request->getContent();
        $data = json_decode($rawBody, true);

        if (is_array($data) && isset($data['peticion']) && is_string($data['peticion'])) {
            $data = json_decode($data['peticion'], true);
        }

        if (!is_array($data) || !isset($data['usuario'])) {
            return new \Illuminate\Http\JsonResponse(['error' => 'Usuario no indicado'], 400);
        }

        $usuario = $data['usuario'];

        try {
            $usuario = Empleado::getEmpleadoByName($usuario);
            $menues = $usuario->getItemsMenu();
            return new \Illuminate\Http\JsonResponse(['menues' => $menues]);
        } catch (Exception $e) {
            return new \Illuminate\Http\JsonResponse(['error' => $e->getMessage()], 500);
        }
    }
}


