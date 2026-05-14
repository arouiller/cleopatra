<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

use App\Model\Parametro;
use App\Model\Comprobante;
use App\Model\Venta;
use App\Model\Empleado;
use Carbon\Carbon;

class Comision extends Model
{    
    protected $table = 'comisiones';
    
    protected $primaryKey = 'comision__id';
    
    public static function getComisionesDetalladas($data){
        /*
         * fechaDesde
         * fechaHasta
         * vendedor
         */
        $aux = Comision::with(['Venta']);
        if(property_exists($data, 'fechaDesde')){
            $aux = $aux->whereDate('comision__fecha', '>=', $data->fechaDesde);
        }
        
        if(property_exists($data, 'fechaHasta')){
            $aux = $aux->whereDate('comision__fecha', '<=', $data->fechaHasta);
        }
        
        if(property_exists($data, 'vendedor')){
            $aux = $aux->where('vendedor__id', $data->vendedor->id);
        }
        
        $aux = $aux->orderBy('venta__id', 'desc');
        
        $resultados = $aux->get();
        
        foreach ($resultados as $resultado){
            $resultado->monto = $resultado->comision__valor_total;
            $resultado->comprobante__id = $resultado->Venta->comprobante__id;
            $resultado->empleado = Empleado::findById($resultado->vendedor__id);
            $resultado->comision__fecha = Carbon::parse($resultado->comision__fecha)->format('d/m/Y');
        }
        
        return $resultados;
    }
    
    public static function getComisiones($fechaDesde, $fechaHasta){

        $aux =
        DB
        ::table('ventas')
        ->join('comisiones', 'ventas.venta__id', '=', 'comisiones.venta__id')
        ->join('users', 'users.id', '=', 'comisiones.vendedor__id')
        ->select(DB::raw('comisiones.vendedor__id as vendedor__id, sum(comisiones.comision__valor_total) as monto'))
        ->groupBy('comisiones.vendedor__id')
        ->orderBy('monto', 'desc');
        
        /*->select(DB::raw('venta__fecha_emision'));*/
        if($fechaDesde){
            $aux = $aux->whereDate('ventas.venta__fecha_emision', '>=', $fechaDesde);
        }
        if($fechaHasta){
            $aux = $aux->whereDate('venta__fecha_emision', '<=', $fechaHasta);
        }
        
        $resultados = $aux->get();
        
        $comisiones = [];
        foreach($resultados as $resultado){
            $aux = new \stdClass();
            $aux->comision__valor_total = $resultado->monto;    
            $aux->vendedor__id = $resultado->vendedor__id;
            
            $aux->empleado = Empleado::findById($resultado->vendedor__id);
            $comisiones[] = $aux;
        }
        
        return $comisiones;
    }
    
    public function Venta(){
        return $this->hasOne('App\Model\Venta', 'venta__id', 'venta__id');
    }

    public function Empleado(){
        return $this->hasOne('App\Model\Empleado', 'id', 'vendedor__id');
    }
    
    public static function generarComision($venta, $vendedor){
        $comision = null;
        $controlarComision = Parametro::searchById('REGISTRAR_COMISION');
        if ($controlarComision && $controlarComision->getValor() == 'SI'){
            $reg_comision = Parametro::searchById('VALOR_COMISION');
            if($reg_comision){
                $comprobante = Comprobante::searchById($venta->comprobante__id);
                
                $porcentaje_comision = $reg_comision->getValor();
                $total_venta = $comprobante->comprobante__neto;
                $valor_comision = $total_venta * $porcentaje_comision / 100;
                
                $comision = new Comision();
                $comision->vendedor__id = $vendedor->id;
                $comision->venta__id = $venta->venta__id;
                $comision->comision__valor_total_venta = $total_venta;
                $comision->comision__porcentaje = $porcentaje_comision;
                $comision->comision__valor_total = $valor_comision;
                $comision->comision__fecha = $venta->venta__fecha_emision;
                
                $comision->save();
            }
        }
        return $comision;
    }

}