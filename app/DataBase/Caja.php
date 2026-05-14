<?php

namespace App\DataBase;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    
    protected $table = 'cajas';
    protected $primaryKey = 'caja__id';
    
    public function MedioDePago(){
        return $this->hasOne('\App\DataBase\MediosDePago');
    }

}
