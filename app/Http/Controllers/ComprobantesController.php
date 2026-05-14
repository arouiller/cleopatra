<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Comprobante;
use PDF;
use App\Model\Cleopatra;

class ComprobantesController extends Controller
{
    
    public function getPDF($id){
        /*$comprobante = Comprobante::searchByID($id);*/
        $comprobante = Comprobante::getComprobante($id);
        
        /*$aux = new Carbon($comprobante->comprobante__fecha_emision);*/
		/*$aux = Carbon::createFromFormat('d/m/Y', $comprobante->comprobante__fecha_emision);*/
        $aux = Cleopatra::createDate($comprobante->comprobante__fecha_emision);
        $comprobante->comprobante__fecha_emision = $aux->format('d/m/Y');
        
        /*$aux = new Carbon($comprobante->comprobante__fecha_vencimiento);*/
		/*$aux = Carbon::createFromFormat('d/m/Y', $comprobante->comprobante__fecha_vencimiento);*/
        $aux = Cleopatra::createDate($comprobante->comprobante__fecha_vencimiento);
        $comprobante->comprobante__fecha_vencimiento = $aux->format('d/m/Y');

        $pdf = PDF::loadView('pdf', compact('comprobante'));
        return $pdf->download('comprobante.pdf');
    }

    public function get(Request $request){
        $error = false;
        $mensaje = "";
        
        $peticion = $this->getPeticion($request);
        
        $idComprobante = strtoupper($peticion['comprobante']['codigo']);
        
        $comprobante = Comprobante::getComprobante($idComprobante);
      
        return new \Illuminate\Http\JsonResponse(['comprobante'=>$comprobante], 200);
    }


}


