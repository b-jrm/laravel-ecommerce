<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use App\Traits\Exchangerate;
use App\Traits\Geolocation;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(){

        Geolocation::location();
        // dd(phpinfo(INFO_ENVIRONMENT));
        Exchangerate::rates();

        // $converterCurrency = Exchangerate::converter(5);
        // dd($converterCurrency);

    }
    
    public function apiResponse($data = null){

        $response = [
            'date' => date('Y-m-d H:i:s'),
            'response' => ( count($data) ? "Successfully" : "Not Found Records" ),
            'count' => count($data),
            'data' => $data,
        ];
        return response()->json($response)->getContent();
    }

    public function alias($collection){
        
        foreach($collection->attributes as $attribute => $value){
            if( !empty($collection->alias[$attribute]) ){
                unset($collection->attributes[$attribute]);
                $collection->attributes[$collection->alias[$attribute]] = $value;
            }
        }
        
    }

    public function stop($data, $type = 'dd'){

        if($type == 'dd')
            dd($data);
        else{
            echo "<pre><b>Stop Code</b><br>";
            echo "<b>TypeData</b> ".gettype($data);
            echo "<br>".print_r($data, true);
            exit;
        }
        
    }

    public function log(String $log){
        Log::channel('single')->info($log);
    }
    

}
