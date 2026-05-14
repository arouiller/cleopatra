<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\TipoComprobante;
use App\Model\RenglonComprobante;
use App\Model\ComprobanteMedioDePago;
use App\Model\MedioDePago;
use App\Model\Cliente;
use App\Model\Cleopatra;
use Carbon\Carbon;

class Comprobante extends Model
{
    protected $table = 'comprobantes';
    
    protected $primaryKey = 'comprobante__id';
    
    public function esFactura(){
        return $this->tipo_de_comprobante__id == 1;
    }
    
    public function esNotaDeCredito(){
        return $this->tipo_de_comprobante__id == 2;
    }
    
    public function esNotaDeDebito(){
        return $this->tipo_de_comprobante__id == 3;
    }
    
    public function esRecibo(){
        return $this->tipo_de_comprobante__id == 4;
    }
    
    public function esPresupuesto(){
        return $this->tipo_de_comprobante__id == 5;
    }
    
    public function esCajaChica(){
        return $this->tipo_de_comprobante__id == 6;
    }
    
    public function esIngresoFueraDeSistema(){
        return $this->tipo_de_comprobante__id == 7;
    }
    
    public function esRetiroDeEfectivo(){
        return $this->tipo_de_comprobante__id == 8;
    }
    
    public function tieneCae(){
        return isset($this->comprobante_cae);
    }

    
    public function setCae($cae, $nro, $fecha_vencimiento){
        $this->comprobante_cae = $cae;
        $this->comprobante_cae_fecha_vencimiento = $fecha_vencimiento;
        $this->comprobante_nro = $nro;
        $this->save();
    }

    public function addRenglon($articulo, $cantidad, $precioUnitario, $observaciones=''){
        $renglon = RenglonComprobante::generar($this, $articulo, $cantidad, $precioUnitario, $observaciones);
        $bruto = $renglon->comprobante_detalle__precio_total;
        $neto = $bruto * (1 + $this->comprobante__IVA);
        $this->comprobante__bruto += $bruto;
        $this->comprobante__neto += $neto;
        $this->comprobante__saldo += $neto;
        $this->save();
    }
    
    public static function __searchById($idComprobante){
        return Comprobante::where('comprobante__id', $idComprobante)->first();
    }
    
    public static function searchById( $idComprobante){
        $data = new \stdClass();
        $data->comprobante_id = $idComprobante;
        $comprobantes = Comprobante::searchComprobantes($data, ['Detalles']);
        return $comprobantes->first();
    }
    
    public static function getComprobantesDeCliente($cliente){
        $data = new \stdClass();
        $data->cliente = $cliente;
        return Comprobante::searchComprobantes($data);
    }
    
    public static function searchComprobantes($data, $with=[]){
        /*
         * comprobante_id
         * cliente
         * consaldo
         * vencido
         */
        
        $query =
        Comprobante::with(['TipoDeComprobante', 'Cliente', 'MediosDePago', 'MediosDePago.MedioDePago'])
        ->orderBy('comprobante__id', 'desc')
        ->whereNotIn('tipo_de_comprobante__id', [5]);
        
        $query = $query->with($with);
        
        if(property_exists($data, 'cliente')){
            $query = $query->where('entidad__id', $data->cliente->entidad__id);
        }
        
        if(property_exists($data, 'consaldo')){
            $query = $query->where('comprobante__saldo', '>', 0);
            
            if(property_exists($data, 'vencido')){
                $now = Cleopatra::now();
                $query = $query->whereDate('comprobante__ultimafecha_revision', '<', $now);
            }
            
        }
        
        if(property_exists($data, 'comprobante_id')){
            $query = $query->where('comprobante__id', $data->comprobante_id);
        }
        
        //throw new \Exception($query->toSql());
        // throw new \Exception(print_r([$query->toSql(), $query->getBindings()], TRUE));
        
        $comprobantes = $query->get();
        
        foreach($comprobantes as $comprobante){
            $comprobante->comprobante__fecha_emision = Cleopatra::date2str($comprobante->comprobante__fecha_emision);
            $comprobante->comprobante__fecha_vencimiento = Cleopatra::date2str($comprobante->comprobante__fecha_vencimiento);
        }
        return $comprobantes;
    }
    
    public function setFechaVencimiento($fecha){
        $this->comprobante__fecha_vencimiento = $fecha;
        $this->save();
    }
    
    public function setUltimaRevision($fecha){
        $this->comprobante__ultimafecha_revision = $fecha;
        $this->save();
    }
    
    public static function getComprobante($comprobante_id){
        $query =
        Comprobante::with(['TipoDeComprobante', 'Cliente', 'MediosDePago', 'MediosDePago.MedioDePago', 'Detalles']);
        
        $query = $query->where('comprobante__id', $comprobante_id);
        
        $comprobante = $query->first();
        
        $comprobante->comprobante__fecha_emision = Cleopatra::date2str($comprobante->comprobante__fecha_emision);
        $comprobante->comprobante__fecha_vencimiento = Cleopatra::date2str($comprobante->comprobante__fecha_vencimiento);
        return $comprobante;
    }
    
    public static function getPresupuestosDeCliente($cliente){
        $comprobantes =
            Comprobante
                ::where('entidad__id', $cliente->entidad__id)
                ->whereIn('tipo_de_comprobante__id', [5])
                ->with(['TipoDeComprobante', 'Cliente', 'MediosDePago', 'MediosDePago.MedioDePago', 'Detalles'])
                ->orderBy('comprobante__id', 'desc')
                ->get();
        foreach($comprobantes as $comprobante){
            $comprobante->comprobante__fecha_emision = Cleopatra::date2str($comprobante->comprobante__fecha_emision);
            $comprobante->comprobante__fecha_vencimiento = Cleopatra::date2str($comprobante->comprobante__fecha_vencimiento);
        }
        return $comprobantes;
    }
    
    public function pagar($medioPago, $monto){
        $aux = new ComprobanteMedioDePago();
        $aux->medio_de_pago__id = $medioPago->medio_de_pago__id;
        $aux->comprobante__id = $this->comprobante__id;
        $aux->medios_de_pago_comprobantes__monto = $monto;
        $aux->save();
        return $aux;
    }
    
    public function TipoDeComprobante(){
        return $this->hasOne('App\Model\TipoComprobante', 'tipo_de_comprobante__id', 'tipo_de_comprobante__id');
    }
    
    public function Cliente(){
        return $this->hasOne('App\Model\Cliente', 'entidad__id', 'entidad__id');
    }
    
    public function Detalles(){
        return $this->hasMany('App\Model\RenglonComprobante', 'comprobante__id', 'comprobante__id');
    }
    
    public function MediosDePago(){
        return $this->hasMany('App\Model\ComprobanteMedioDePago', 'comprobante__id', 'comprobante__id');
    }
    
}