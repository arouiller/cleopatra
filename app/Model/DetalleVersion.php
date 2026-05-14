<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class DetalleVersion extends Model
{    
    protected $table = 'versiones_contenido';
    
    protected $primaryKey = 'version_contenido__id';
}