<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class LocalDeposito extends Model
{    
    protected $table = 'locales_depositos';
    
    protected $primaryKey = 'locales_depositos__id';
    
    public static function create($local, $deposito){
        $aux = new LocalDeposito();
        $aux->local__id = $local->local__id;
        $aux->deposito__id = $deposito->deposito__id;
        $aux->locales_depositos__defecto = 'NO';
        $aux->save();
        return $aux;
    }
   
}