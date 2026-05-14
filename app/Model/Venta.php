<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use Carbon\Carbon;

class Venta extends Model
{    
    protected $table = 'ventas';
    
    protected $primaryKey = 'venta__id';
    
    protected $esVenta = 'YES';
    protected $noEsVenta = 'NO';
    
    protected $esPresupuesto = 'YES';
    protected $noEsPresupuesto = 'NO';
    
    protected $esDevolucion = 'YES';
    protected $noEsDevolucion = 'NO';
    
    public static function registrarPresupuesto($local, $operador, $vendedor, $cliente, $fecha){
        $presupuesto = new Venta();
        $presupuesto->local__id = $local->local__id;
        $presupuesto->venta__fecha_emision = $fecha;
        if($operador){
            $presupuesto->operador__id = $operador->id;
        }
        
        if($vendedor){
            $presupuesto->vendedor__id = $vendedor->id;
        }
        
        if($cliente){
            $presupuesto->entidad__id = $cliente->entidad__id;
        }
        
        $presupuesto->venta__espresupuesto = $presupuesto->esPresupuesto;
        $presupuesto->venta__esdevolucion = $presupuesto->noEsDevolucion;
        $presupuesto->venta__esventa = $presupuesto->noEsVenta;
        
        $presupuesto->save();
        return $presupuesto;
    }
    
    public static function registrar($local, $operador, $vendedor, $cliente, $fecha){
        $venta = new Venta();
        $venta->local__id = $local->local__id;
        $venta->venta__fecha_emision = $fecha;
        if($operador){
            $venta->operador__id = $operador->id;
        }
        
        if($vendedor){
            $venta->vendedor__id = $vendedor->id;
        }
        
        if($cliente){
            $venta->entidad__id = $cliente->entidad__id;
        }
        
        $venta->venta__espresupuesto = $venta->noEsPresupuesto;
        $venta->venta__esdevolucion = $venta->noEsDevolucion;
        $venta->venta__esventa = $venta->esVenta;
        
        $venta->save();
        return $venta;
    }
    
    public function asociarComprobante($comprobante){
        $this->comprobante__id = $comprobante->comprobante__id;
        $this->save();
    }
    
    public function addRenglon($articulo, $cantidad){
        $renglon = RenglonVenta::registrar($this, $articulo, $cantidad);
        return $renglon;
    }
    
    public static function registrarDevolucion($local, $operador, $vendedor, $cliente, $fecha){
        $devolucion = new Venta();
        $devolucion->local__id = $local->local__id;
        $devolucion->venta__fecha_emision = $fecha;
        if($operador){
            $devolucion->operador__id = $operador->id;
        }
        
        if($vendedor){
            $devolucion->vendedor__id = $vendedor->id;
        }
        
        if($cliente){
            $devolucion->entidad__id = $cliente->entidad__id;
        }
        
        $devolucion->venta__espresupuesto = $devolucion->noEsPresupuesto;
        $devolucion->venta__esdevolucion = $devolucion->esDevolucion;
        $devolucion->venta__esventa = $devolucion->noEsVenta;
        
        $devolucion->save();
        return $devolucion;
    }
    
    public static function getVentasMensuales($anio){
        $meses = [12, 11, 10, 9, 8, 7, 6, 5, 4, 3, 2, 1];
        $meses_n = ['Diciembre', 'Noviembre', 'Octubre', 'Septiembre', 'Agosto', 'Julio', 'Junio', 'Mayo', 'Abril', 'Marzo', 'Febrero', 'Enero'];
        $resultado = [];
        foreach($meses as $index=>$mes){
            $aux =
            DB
            ::table('ventas')
            ->join('medios_de_pago_comprobantes', 'medios_de_pago_comprobantes.comprobante__id', '=', 'ventas.comprobante__id')
            ->join('medios_de_pagos', 'medios_de_pagos.medio_de_pago__id', '=', 'medios_de_pago_comprobantes.medio_de_pago__id')
            ->select(DB::raw('medios_de_pagos.medio_de_pago__nombre as mediodepago, sum(medios_de_pago_comprobantes__monto) as monto'))
            ->where('venta__esventa', 'YES')
            ->whereYear('venta__fecha_emision', '=', $anio)
            ->whereMonth('venta__fecha_emision', '=', $mes)
            ->groupBy('medios_de_pagos.medio_de_pago__nombre')
            ->get();
            $resumenAnio = new \stdClass();
            $resumenAnio->mes = $meses_n[$index];
            $resumenAnio->index = 12-$index;
            $resumenAnio->ventas = $aux;
            $resultado[]= $resumenAnio;
        }
        return $resultado;
    }
    
    public static function getVentasEnDia($anio, $mes, $dia){
        
        $ventas =
        DB
        ::table('ventas')
        ->select(DB::raw('venta__id as venta__id, comprobante__id as comprobante__id'))
        ->where('venta__esventa', 'YES')
        ->whereYear('venta__fecha_emision', '=', $anio)
        ->whereMonth('venta__fecha_emision', '=', $mes)
        ->whereDay('venta__fecha_emision', '=', $dia)
        ->orderBy('venta__id', 'desc')
        ->get();
        
        $resultado = [];
        
        foreach($ventas as $venta){
            $aux =
            DB
            ::table('ventas')
            ->join('medios_de_pago_comprobantes', 'medios_de_pago_comprobantes.comprobante__id', '=', 'ventas.comprobante__id')
            ->join('medios_de_pagos', 'medios_de_pagos.medio_de_pago__id', '=', 'medios_de_pago_comprobantes.medio_de_pago__id')
            ->select(DB::raw('medios_de_pagos.medio_de_pago__nombre as mediodepago, sum(medios_de_pago_comprobantes__monto) as monto'))
            ->where('venta__id', $venta->venta__id)
            ->groupBy('medios_de_pagos.medio_de_pago__nombre')
            ->get();
            
            $resumenAnio = new \stdClass();
            $resumenAnio->venta = $venta->venta__id;
            $resumenAnio->index = $venta->comprobante__id;
            $resumenAnio->ventas = $aux;
            $resultado[]= $resumenAnio;
        }
        
        return $resultado;
    }
    
    public static function getVentasDiarias($anio, $mes){
        $cantidadDias = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
        $resultado = [];
        for($dia = $cantidadDias; $dia >=1; $dia--){
            $aux =
            DB
            ::table('ventas')
            ->join('medios_de_pago_comprobantes', 'medios_de_pago_comprobantes.comprobante__id', '=', 'ventas.comprobante__id')
            ->join('medios_de_pagos', 'medios_de_pagos.medio_de_pago__id', '=', 'medios_de_pago_comprobantes.medio_de_pago__id')
            ->select(DB::raw('medios_de_pagos.medio_de_pago__nombre as mediodepago, sum(medios_de_pago_comprobantes__monto) as monto'))
            ->where('venta__esventa', 'YES')
            ->whereYear('venta__fecha_emision', '=', $anio)
            ->whereMonth('venta__fecha_emision', '=', $mes)
            ->whereDay('venta__fecha_emision', '=', $dia)
            ->groupBy('medios_de_pagos.medio_de_pago__nombre')
            ->get();
            
            $resumenAnio = new \stdClass();
            $fecha = Carbon::createFromDate($anio, $mes, $dia);
            $resumenAnio->dia = $fecha->format('d/m/Y');
            $resumenAnio->index = $dia;
            $resumenAnio->ventas = $aux;
            $resultado[]= $resumenAnio;
        }
        
        return $resultado;
    }
    
    public static function getVentasAnuales($anioDesde = null, $anioHasta = null){
        $anios = Venta::getMinMaxAnio();
        if(!$anioDesde){
            $anioDesde = $anios['min_anio'];
        }
        
        if(!$anioHasta){
            $anioHasta = $anios['max_anio'];
        }
        
        $resultado = [];
        for($anio=$anioHasta; $anio>=$anioDesde; $anio--){
            $aux =
            DB
            ::table('ventas')
            ->join('medios_de_pago_comprobantes', 'medios_de_pago_comprobantes.comprobante__id', '=', 'ventas.comprobante__id')
            ->join('medios_de_pagos', 'medios_de_pagos.medio_de_pago__id', '=', 'medios_de_pago_comprobantes.medio_de_pago__id')
            ->select(DB::raw('medios_de_pagos.medio_de_pago__nombre as mediodepago, sum(medios_de_pago_comprobantes__monto) as monto'))
            ->where('venta__esventa', '=', 'YES')
            ->whereYear('venta__fecha_emision', '=', $anio)
            ->groupBy('medios_de_pagos.medio_de_pago__nombre')
            ->get();
            $resumenAnio = new \stdClass();
            $resumenAnio->anio = $anio;
            $resumenAnio->index = $anio;
            $resumenAnio->ventas = $aux;
            $resultado[]= $resumenAnio;
        }
        
        return $resultado;
    }
    
    public static function getMinMaxAnio(){
        $aux =
        DB
        ::table('ventas')
        ->select(DB::raw('max(venta__fecha_emision) as max_fecha_emision, min(venta__fecha_emision) as min_fecha_emision'))
        ->first();
        /*$maxAnio = new Carbon($aux->max_fecha_emision);*/
        /*$maxAnio = Cleopatra::createDate($aux->max_fecha_emision);*/
	$maxAnio = new Carbon($aux->max_fecha_emision);
        $maxAnio = $maxAnio->year;
        
        /*$minAnio = new Carbon($aux->min_fecha_emision);*/
        /*$minAnio = Cleopatra::createDate($aux->min_fecha_emision);*/
	$minAnio = new Carbon($aux->min_fecha_emision);
        $minAnio = $minAnio->year;
        
        return ['max_anio'=>$maxAnio, 'min_anio'=>$minAnio];
    }
}