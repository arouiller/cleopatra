<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Parametro;
use Carbon\Carbon;

class Cleopatra
{
    
    public static $default_date_format = 'd/m/Y';
    
    public static function getPrintDateFormat(){
        $parametro = Parametro::searchById('FORMATO_FECHA_PRINT');
        if(!$parametro){
            $parametro = Cleopatra::$default_date_format;
        }
        return $parametro;
    }
    
    public static function getDatabaseDateFormat(){
        $parametro = Parametro::searchById('FORMATO_FECHA_DDBB');
        if(!$parametro){
            $parametro = Cleopatra::$default_date_format;
        }
        return $parametro;
    }
    
    public static function now(){
        return Carbon::now('America/Argentina/Buenos_Aires');
    }
    
    public static function createDate($date){
        $formato = Cleopatra::getPrintDateFormat();
        return  Carbon::createFromFormat($formato, $date);
    }
    
    public static function createDateComplete($anio, $mes, $dia, $hora=0, $min=0, $seg=0){
        $fecha = Cleopatra::now();
        $fecha->setDate($anio, $mes, $dia);
        $fecha->setTime($hora, $min, $seg);
        return $fecha;
    }
    
    public static function str2date($str, $format = null){
        if(!$format){
            $format = Cleopatra::getPrintDateFormat();
        }
        return  Carbon::createFromFormat($format, $str);
    }
    
    public static function date2str($date, $format =  null){
        if(!$format){
            $format = Cleopatra::getPrintDateFormat();
        }
        $carbon_date = new Carbon($date);
        /*$formato = Cleopatra::getPrintDateFormat();*/
        return $carbon_date->format($format);
    }
    
    public static function getCalcularVencimiento(){
        $calcularVencimiento = Parametro::searchById('CALCULAR_VENCIMIENTO');
        if($calcularVencimiento){
            return $calcularVencimiento->getValor();
        }else{
            return 'NO';
        }
    }
    
    public static function getCotizacionDolar(){
        return Parametro::searchById('COTIZACION_DOLAR')->getValor();
    }
    
    public static function getFechaVencimiento($date){
        $meses = Parametro::searchById('VENCIMIENTO_MESES')->getValor();
        $dias = Parametro::searchById('VENCIMIENTO_DIAS')->getValor();
        
        $resultado = new Carbon($date);
        $resultado = $resultado->addMonths($meses)->addDays($dias);

        return $resultado;
    }
    
    public static function getFacturaElectronica(){
        $parametro = Parametro::searchById('FACTURA_ELECTRONICA');
        if($parametro){
            return $parametro->getValor();
        }else{
            return 'NO';
        }
    }
    
    public static function getInteresPorMora(){
        $parametro = Parametro::searchById('INTERES_POR_MORA');
        if($parametro){
            return $parametro->getValor();
        }else{
            return 0;
        }
    }
}