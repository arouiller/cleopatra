<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Caja;
use App\Model\LocalDeposito;
use App\Model\Deposito;
use App\Model\MedioDePago;

class Local extends Model
{    
    protected $table = 'locales';
    
    protected $primaryKey = 'local__id';
    
    public static function searchById($id){
        return Local::where('local__id', $id)->first();
    }
    
    public function getPuntoDeVenta(){
        $data = new \stdClass();
        $data->local_id = $this->local__id;
        $puntosDeVenta = PuntoDeVenta::searchByData($data);
        return $puntosDeVenta->first();
    }
    
    public static function registrar($data){
        /**
         * 
         * $data->nombre;
         */
        $local = new Local();
        $local->local__nombre = $data->nombre;
        $local->save();
        return $local;
    }
    
    public  function modificar($data){
        /**
         *
         * $data->nombre;
         */
        $local = Local::searchByName($data->nombre);
        if($local){
            throw new \Exception('Ya existe un local con ese nombre');
        }
        
        $this->local__nombre = $data->nombre;
        $this->save();
        return $this;
    }
    
    public static function searchByName($nombre){
        $aux = Local
            ::where('local__nombre', $nombre)
            ->first();
        
        return $aux;
    }
    
    public static function searchByData($data = null){
        /**
         * $data->nombre
         * $data->empleado
         */
        $query = Local::with([]);
        if(!$data){
            $data = new \stdClass();
        }
        if(property_exists($data, 'nombre')){
            $query = $query->where('local__nombre', 'like', '%'.$data->nombre.'%');
        }
        
        if(property_exists($data, 'empleado')){
            $idsLocal = EmpleadoLocal::getIdsLocales($data->empleado);
            $query = $query->whereIn('local__id', $idsLocal);   
        }
        
        return $query->get();
    }
    
    public function getVentasDeArticulo($fechaDesde = null, $fechaHasta = null){
        $ventas = DB
                    ::table('articulos')
                    ->select(
                        'articulos.articulo__id',
                        'articulos.articulo__codigo',
                        'articulos.articulo__nombre',
                        'articulos.articulo__fraccionado',
                        'articulos.articulo__controlarstock',
                        //DB::raw('SUM(renglones_ventas.renglon_venta__cantidad) as cantidad'))
                        DB::raw('SUM(comprobantes_detalles.comprobante_detalle__cantidad) as cantidad'),
                        DB::raw('SUM(comprobantes_detalles.comprobante_detalle__precio_total) as precio_total'))
                    //->join('renglones_ventas', 'articulos.articulo__id', '=', 'renglones_ventas.articulo__id')
                    ->join('comprobantes_detalles', 'comprobantes_detalles.articulo__id', '=', 'articulos.articulo__id')
                    ->join('comprobantes', 'comprobantes_detalles.comprobante__id', '=', 'comprobantes.comprobante__id')
                    ->join('ventas', 'ventas.comprobante__id', '=', 'comprobantes.comprobante__id')

                    ->where('ventas.local__id', '=', $this->local__id);
        if($fechaDesde){
            $ventas = $ventas->whereDate('venta__fecha_emision', '>=', $fechaDesde);
        }
        if($fechaHasta){
            $ventas = $ventas->whereDate('venta__fecha_emision', '<=', $fechaHasta);
        }
        $ventas = $ventas->groupBy(
                        'articulos.articulo__id',
                        'articulos.articulo__codigo',
                        'articulos.articulo__nombre',
                        'articulos.articulo__fraccionado',
                        'articulos.articulo__controlarstock'
                        )
                    ->orderBy('cantidad', 'desc')
                    ->get();
        $aux = array();
        foreach($ventas as $venta){
            $arr = get_object_vars($venta);
            $cantidad = $arr['cantidad'];
            unset($arr['cantidad']);
            $preciototal = $arr['precio_total'];
            unset ($arr['precio_total']);
            $i =  new Articulo();
            $i->fill($arr);
            $aux[] = array('articulo'=>$i, 'cantidad'=>$cantidad, 'precio_total'=>$preciototal);
        }
        return $aux;
    }
    
    public function getCajas(){
        $cajas =
        Caja
        ::where('local__id', $this->local__id)
        /*->where('medio_de_pago__id', '!=', MedioDePago::$CUENTA_CORRIENTE)*/
        ->with(['MedioDePago'])
        ->get();
        return $cajas;
    }
    
    public function getCaja($medioPago){
        $caja =
           Caja
            ::where('medio_de_pago__id', $medioPago->medio_de_pago__id)
            ->where('local__id', $this->local__id)
            ->first();
        return $caja;
        
    }
    
    public function getCajaPorId($idCaja){
        $caja =
           Caja
            ::where('local__id', $this->local__id)
            ->where('caja__id', $idCaja)
            ->first();
        return $caja;
    }
    
    public function getDepositoPorDefecto(){
        $aux =
        LocalDeposito
        ::where('local__id', $this->local__id)
        ->where('locales_depositos__defecto', 'YES')->first();
        $deposito = null;
        if($aux){
            $deposito = Deposito::searchById($aux->deposito__id);
        }
        return $deposito;
    }
}