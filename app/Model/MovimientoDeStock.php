<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class MovimientoDeStock extends Model
{
    protected $table = 'movimientos_stock';
    
    protected $primaryKey = 'movimientos_stock__id';
}