<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use App\Model\VersionCleopatra;

class CleopatraController extends Controller
{
    public function versiones(Request $request){
        $versiones = VersionCleopatra::getVersiones();
        return new \Illuminate\Http\JsonResponse(['versiones'=>$versiones]);
    }
}
