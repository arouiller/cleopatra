<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\DetalleVersion;

class VersionCleopatra extends Model
{    
    protected $table = 'versiones';
    
    protected $primaryKey = 'version__id';
    
    public function Detalles(){
        return $this->hasMany('App\Model\DetalleVersion', 'version__id', 'version__id');
    }
    
    public static function getVersiones(){
        return VersionCleopatra::with(['Detalles'])->orderBy('version__id', 'desc')->get();
    }
}