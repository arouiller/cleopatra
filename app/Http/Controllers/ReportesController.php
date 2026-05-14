<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Local;
use App\Model\NotaDeCredito;
use App\Model\TipoDeIVA;
use App\Model\Articulo;
use App\Model\Venta;
use App\Model\Factura;
use App\Model\Cliente;
use App\Model\MedioDePago;
use App\Model\Comprobante;
use App\Model\Cleopatra;

class ReportesController extends Controller
{
    
    public function getVentasDeArticulos(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $codigoLocal = strtoupper($peticion['local']['codigo']);
        
        $fechaDesde = null;
        if(array_key_exists('fechadesde', $peticion)){
            $fechaDesde = $peticion['fechadesde'];
            $fechaDesde = Cleopatra::createDate($fechaDesde)->setTime(0,0,0);
        }
        
        $fechaHasta = null;
        if(array_key_exists('fechahasta', $peticion)){
            $fechaHasta = $peticion['fechahasta'];
            $fechaHasta = Cleopatra::createDate($fechaHasta)->setTime(23,59,59);
            
        }

        $local = Local::searchById($codigoLocal) ;
        if(!$local){
            $error = true;
            $mensaje = "<br>El codigo de local no es correcto";
        }
        
        if($error){
            return new \Illuminate\Http\JsonResponse(['error'=>$mensaje], 404);
        }
        
        $ventas = $local->getVentasDeArticulo($fechaDesde, $fechaHasta);
        
        return new \Illuminate\Http\JsonResponse(['listado'=>$ventas], 200);
    }
}


