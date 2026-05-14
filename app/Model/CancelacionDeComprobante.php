<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class CancelacionDeComprobante extends Model
{    
    protected $table = 'cancelaciones_comprobantes';
    
    protected $primaryKey = 'cancelaciones_comprobantes__id';

    
    public static function cancelarComprobantes($comprobantePositivo, $comprobanteNegativo, $fecha){
        $monto = min(
                        $comprobantePositivo->comprobantes_cuentas_corrientes__saldo,
                        $comprobanteNegativo->comprobantes_cuentas_corrientes__saldo);
        $cancelacion = new CancelacionDeComprobante();
        $cancelacion->cancelaciones_comprobantes__monto = $monto;
        $cancelacion->comprobantes_cuentas_corrientes_origen__id = $comprobantePositivo->comprobantes_cuentas_corrientes__id;
        $cancelacion->comprobantes_cuentas_corrientes_destino__id = $comprobanteNegativo->comprobantes_cuentas_corrientes__id;
        $cancelacion->cancelaciones_comprobantes__fecha = $fecha;
        $cancelacion->save();
        
        $comprobantePositivo->comprobantes_cuentas_corrientes__saldo -= $monto;
        $comprobantePositivo->save();
        
        $comprobanteNegativo->comprobantes_cuentas_corrientes__saldo -= $monto;
        $comprobanteNegativo->save();
        
        return $cancelacion;
    }
}