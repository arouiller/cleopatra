<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use DB;

class Empresa extends Model
{
    protected $table = 'empresas';
    
    protected $primaryKey = 'empresa__id';

    
    public static function getDefault(){
        return Empresa::where('empresa__default', 'SI')->first();
    }
    
    
}