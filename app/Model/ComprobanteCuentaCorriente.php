<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;


use App\Model\ExistenciaEnStock;

class ComprobanteCuentaCorriente extends Model
{    
    protected $table = 'comprobantes_cuentas_corrientes';
    
    protected $primaryKey = 'comprobantes_cuentas_corrientes__id';
    
    public static function generar($cuentaCorriente, $comprobante, $monto){
        $aux = new ComprobanteCuentaCorriente();
        $aux->cuenta_corriente__id = $cuentaCorriente->cuenta_corriente__id;
        $aux->comprobante__id = $comprobante->comprobante__id;
        $aux->comprobantes_cuentas_corrientes__signo = $comprobante->comprobante__signo;
        $aux->comprobantes_cuentas_corrientes__monto = $monto;
        $aux->comprobantes_cuentas_corrientes__saldo = $monto;
        $aux->comprobantes_cuentas_corrientes__fecha_emision = $comprobante->comprobante__fecha_emision;
        $aux->comprobantes_cuentas_corrientes__fecha_vencimiento = $comprobante->comprobante__fecha_vencimiento;
        $aux->save();
        return $aux;
    }
    
    public function Comprobante(){
        return $this->hasOne('App\Model\Comprobante', 'comprobante__id', 'comprobante__id');
    }
}