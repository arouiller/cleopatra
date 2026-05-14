<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Cliente;
use App\Model\CuentaCorriente;

use Excel;

class ExportController extends Controller
{

    public function toExcel(Request $request){
        $error = false;
        $items = $this->getPeticion($request);
        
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
    }
}


