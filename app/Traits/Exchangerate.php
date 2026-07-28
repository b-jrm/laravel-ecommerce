<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\File;

class Exchangerate
{

    public const PATH_RATES_JSON = 'rates/Exchange.json';

    // protected static $urlbase = "https://www.exchangerate-api.com";
    protected static $urlbase = "https://api.exchangerate-api.com";
    protected static $version = "v4";

    protected static $log;

    protected static $url;
    protected static $method;
    protected static $statement;
    protected static $headers;
    protected static $body;
    protected static $error = [];

    public static function rates($return = false){

        self::$log .= "\n\n** Exchangerate::rates()";

        $exchange = Storage::get(self::PATH_RATES_JSON);

        $exchange = json_decode($exchange, true);

        // dd($exchange);

        $is_exchange = false;

        if( !empty($exchange) ){

            self::$log .= "\n|   exchange (type: ".gettype($exchange)."): \n".json_encode($exchange);

            // Exists File Exchange Rates

            $time_last_updated = date("Y-m-d", $exchange['time_last_updated']);
            // dd($time_last_updated);
            $is_exchange = ( $time_last_updated >= date("Y-m-d") && !empty($exchange['rates']) );

        }
        // dd($is_exchange);
        if(!$is_exchange){

            // Obtener la ultima Tasa de cambio de moneda
            self::$url = self::$urlbase."/".self::$version."/latest/".mb_strtoupper(env('CONF_CURRENCY'));

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                // 'CJ-Access-Token: '.self::$token,
            ];

            $result = self::execute();
            // dd($result);

            if( !empty($result['response']['rates']) ){
                $is_exchange = true;
                $exchange = $result['response'];
                Storage::put(self::PATH_RATES_JSON, json_encode($result['response'], JSON_PRETTY_PRINT));
            }else
                self::$log .= "\n| Not found exchange rate of currencies today";

        }

        if( $is_exchange && $return && !empty($exchange) ) return $exchange;

    }

    public static function converter($amount = 1, $from = 'USD', $to = ''){

        if( strlen($to) === 0 ) $to = env('CONF_CURRENCY', 'COP');

        self::$log = "\n\n** Exchangerate::converter(amount: {$amount}, from: {$from}, to: {$to})";

        $rates = self::rates(true);
        // dd($rates['rates']);
        self::$log .= "\n|  rates => ".json_encode($rates);
        if( !empty($rates['rates']) ){
            $rate = ( isset($result['rates'][$to]) ? $result['rates'][$to] : 0 );
            $rate_amount = $amount * $rate;
            self::$log .= "\n|  rate_amount (amount: {$amount} * rate: {$rate}) => {$rate_amount}";
            self::setLog("exchangerate_".date('Ymd').".txt");
            // return "Current currency: {$rate}, {$amount} {$from} are {$rate_amount} {$to}";
            return number_format($rate_amount, env('CONF_DECIMAL_CURRENCY', 0), env('CONF_DECIMAL_SEPARATOR'), env('CONF_THOUSANDS_SEPARATOR'));
        }

        self::$log .= "\n|  return amount same {$amount};";
        self::setLog("exchangerate_".date('Ymd').".txt");

        return number_format($amount, env('CONF_DECIMAL_CURRENCY', 0), env('CONF_DECIMAL_SEPARATOR'), env('CONF_THOUSANDS_SEPARATOR'));

    }

    private static function execute(){

        self::$log .= "\n\n|    ** Exchangerate::execute()";

        self::$log .= "\n|  endpoint (type ".gettype(self::$url)."): ".self::$url; 

        $curl = curl_init(self::$url);
    
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, self::$headers);
        // curl_setopt($curl, CURLOPT_ENCODING, "UTF-8" );
    
        self::$log .= "\n|  method (type ".gettype(self::$method)."): ".self::$method;

        self::$log .= "\n|  headers (type ".gettype(self::$headers)."): \n".json_encode(self::$headers);

        if( !empty(self::$body) ){

            self::$log .= "\n|  body (type ".gettype(self::$body)."): \n".json_encode(self::$body);

            switch(self::$method){
                case 'POST':
                    curl_setopt($curl, CURLOPT_POST, true);
                    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode(self::$body)); 
                break;
            }
        }
        // dd($curl);
        $execute = curl_exec($curl);
        // dd($execute);
        self::$log .= "\n|  execute (type ".gettype($execute)."): \n".json_encode($execute, true);
        
        $response = json_decode($execute, true);
        // dd($response);
        self::$log .= "\n|  response (type ".gettype($response)."): \n".json_encode($response, true);
        
        self::setLog("exchangerate_".date('Ymd').".txt");

        curl_close($curl);

        return [ 'response' => $response, 'debug' => self::$log ];

    }

    private static function setLog($file, $write = 'a+'){

        $text = date('Y-m-d H:i:s') . ' | ' . $_SERVER['HTTP_HOST'] . ' | ' . $_SERVER['PHP_SELF'] . "\n" . self::$log . "\n\n";
        Storage::put('logs/'.$file, $text);

	}
    
}