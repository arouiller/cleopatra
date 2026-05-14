<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\MedioDePago;
use App\Model\MovimientoDeCaja;

class Caja extends Model
{    
    protected $table = 'cajas';
    
    protected $primaryKey = 'caja__id';
    
    public function MedioDePago(){
        return $this->hasOne('App\Model\MedioDePago', 'medio_de_pago__id', 'medio_de_pago__id');
    }
    
    public function recibirPago($comprobante, $monto, $fecha){
        $aux = new MovimientoDeCaja();
        $aux->caja__id = $this->caja__id;
        $aux->medio_de_pago__id = $this->medio_de_pago__id;
        $aux->movimientos_de_caja__monto = $monto;
        $aux->movimiento_de_caja__fecha = $fecha;
        $aux->comprobante__id = $comprobante->comprobante__id;
        $aux->save();
        return $aux;
    }
    
    public function getMovimientos($fechaDesde, $fechaHasta){
        $movimientos =
        MovimientoDeCaja
        ::where('caja__id', $this->caja__id);
        
        if($fechaDesde){
            $movimientos =
            $movimientos
            ->whereDate('movimiento_de_caja__fecha', '>=', $fechaDesde);
        }
        
        if($fechaHasta){
            $movimientos =
            $movimientos
            ->whereDate('movimiento_de_caja__fecha', '<=', $fechaHasta);
        }
        
        $movimientos =
            $movimientos
                ->with(['Comprobante', 'Comprobante.TipoDeComprobante'])
                ->orderBy('movimiento_de_caja__id', 'desc')
                ->get();
        
        foreach($movimientos as $movimiento ){
            $movimiento->movimiento_de_caja__fecha = Cleopatra::date2str($movimiento->movimiento_de_caja__fecha);
        }
        return $movimientos;
    }

}