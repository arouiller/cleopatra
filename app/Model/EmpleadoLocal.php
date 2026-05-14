<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class EmpleadoLocal extends Model
{    
    protected $table = 'usuarios_locales';
    
    protected $primaryKey = 'usuario_local__id';
    
    public static function asociarUsuarioLocal($usuario, $local){
        $aux = new EmpleadoLocal();
        $aux->usuario__id = $usuario->id;
        $aux->local__id = $local->local__id;
        $aux->save();
        return $aux;
    }

    public static function getIdsLocales($usuario){
        $results = EmpleadoLocal::where('usuario__id', $usuario->id)->get();
        $idLocales = [];
        foreach($results as $result){
            $idLocales[] = $result->local__id;
        }
        return $idLocales;
    }
    
    public function Local(){
        return $this->hasOne('App\Model\Local', 'local__id', 'local__id');
    }
}