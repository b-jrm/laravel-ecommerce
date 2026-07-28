<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

trait Geolocation
{

    protected static $urlbase = "https://ipinfo.io/json";

    protected static $url;
    protected static $method;
    protected static $headers;

    protected static $log;
     
    public static function location(){

        self::$log = "\n\n** Geolocation::location()";
            
        self::$method = "GET";
        
        self::$url = self::$urlbase;

        self::$headers = [
            'Content-Type: application/json',
        ];

        $location = self::exec();

        // dd($location);

        if( isset($location['ip']) ){
            $location['loc'] = explode(",", $location['loc']);
            $location['lat'] = (float)$location['loc'][0];
            $location['lng'] = (float)$location['loc'][1];

            // Define Currency

            putenv("CONF_|EO_IP={$location['ip']}");
            config(['CONF_GEO_CITY'=> $location['city']]);
            config(['CONF_GEO_REGION'=> $location['region']]);
            config(['CONF_GEO_COUNTRY'=> $location['country']]);
            config(['CONF_GEO_COORDS'=> [ 'lat' => $location['lat'], 'lng' => $location['lng'] ]]);
            config(['CONF_GEO_PROVIDER'=> $location['org']]);
            config(['CONF_GEO_POSTAL'=> $location['postal']]);
            config(['CONF_GEO_TIMEZONE'=> $location['timezone']]);
            config(['CONF_GEO_DOCS'=> $location['readme']]);
            config(['APP_TIMEZONE'=> $location['timezone']]);
            
            session()->put('geolocation', $location);
        }

        // dd(session()->get('geolocation'));

    }

    public static function exec(){
        
        try{

            self::$log = "\n\n** Geolocation::exec()";

            self::$log .= "\n\nendpoint (type ".gettype(self::$url)."): ".self::$url; 

            $curl = curl_init(self::$url);
        
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER, self::$headers);
            // curl_setopt($curl, CURLOPT_ENCODING, "UTF-8" );
        
            self::$log .= "\n\nmethod (type ".gettype(self::$method)."): ".self::$method;

            self::$log .= "\n\nheaders (type ".gettype(self::$headers)."): \n".json_encode(self::$headers);

            if( !empty(self::$body) ){

                self::$log .= "\n\nbody (type ".gettype(self::$body)."): \n".json_encode(self::$body);

                switch(self::$method){
                    case 'POST':
                        curl_setopt($curl, CURLOPT_POST, true);
                        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode(self::$body)); 
                    break;
                }
            }

            $execute = curl_exec($curl);
            self::$log .= "\n\nexecute (type ".gettype($execute)."): \n".json_encode($execute, true);
                
            $response = json_decode($execute, true);
            self::$log .= "\n\nresponse (type ".gettype($response)."): \n".json_encode($response, true);
            
            self::setLog("geolocation_".date('Ymd').".txt");

            curl_close($curl);

            return $response;

        }catch(Exception $ex){
            // self::$log .= "\nException: Geolocation::exec() => ".$e->getMessage();
            return json_encode([ 'exception' => $e->getMessage() ]);
        }

    }

    private static function setLog($file, $write = 'a+'){
        $text = date('Y-m-d H:i:s') . ' | ' . $_SERVER['HTTP_HOST'] . ' | ' . $_SERVER['PHP_SELF'] . "\n" . self::$log . "\n\n";
        Storage::put('logs/'.$file, $text);
	}
    
}