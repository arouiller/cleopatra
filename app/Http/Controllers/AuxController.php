<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cliente;
use App\Model\CuentaCorriente;

use Excel;

class AuxController extends Controller
{

    public function prueba($id){
        $items = Cliente::all();
        $items = [];
        $items[] = ['uno'=>1, 'dos'=>6, 'tres'=>11];
        $items[] = ['uno'=>2, 'dos'=>7, 'tres'=>12];
        $items[] = ['uno'=>3, 'dos'=>8, 'tres'=>13];
        $items[] = ['uno'=>4, 'dos'=>9, 'tres'=>14];
        $items[] = ['uno'=>5, 'dos'=>10, 'tres'=>15];
        Excel::create(
            'Clientes', 
            function($excel) use ($items){
                $excel->sheet(
                    'Hoja1', 
                    function($sheet) use ($items){
                        $sheet->fromArray($items);
                    });        
            }
        )->export('xls');
        
        
        $cliente = Cliente::getCliente($id);
        $cuentaCorriente = CuentaCorriente::getCuentaCorrienteCliente($cliente);
        
        $comprobantes =  $cuentaCorriente->balancearComprobantes();
        echo "<pre>"; print_r($comprobantes);die;
        return new \Illuminate\Http\JsonResponse(['locales'=>Local::get()]);
    }
}


