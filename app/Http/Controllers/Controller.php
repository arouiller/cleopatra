<?php
namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function getPeticion(\Illuminate\Http\Request $request)
    {
        $rawBody = $request->getContent();
        $data = json_decode($rawBody, true);

        if (is_array($data) && isset($data['peticion']) && is_string($data['peticion'])) {
            $data = json_decode($data['peticion'], true);
        }

        return is_array($data) ? $data : [];
    }
}


