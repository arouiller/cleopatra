<?php

namespace App\DataBase;

use Illuminate\Database\Eloquent\Model;

class CuentaCorriente extends Model
{
    protected $table = 'cuentas_corrientes';
    protected $primaryKey = 'cuenta_corriente__id';
}
