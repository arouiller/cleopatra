<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class PrecioArticulo extends Model
{    
    protected $table = 'precios';
    
    protected $primaryKey = 'precio__id';
    
    public function Articulo(){
        return $this->hasOne('App\Model\Articulo', 'articulo__id', 'articulo__id');
    }
}