<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Usuario extends Model
{    
    protected $table = 'users';
    
    protected $primaryKey = 'id';
    
    public static function getByName($nombre){
        return Usuario::where('name', $nombre)->first();
    }
    
    public static function validar($nombre, $password){
        $usuario = 
            Usuario::where('name', $nombre)->first();
        if(!$usuario){
            return false;
        }
        
        
        return bcrypt($password);
        return $usuario->password == bcrypt($password);
    }
    
}