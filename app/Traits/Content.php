<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

 /**
 * ----------------------------------
 * Example types:
 * 
 * $data = array(1, 1., null, new stdClass, 'foo', false);
 * 
 * foreach ($data as $value) {
 *      echo gettype($value), "\n";
 * }
 * 
 * integer
 * double
 * null
 * object
 * string
 * boolean
 */

trait Content
{
    
    public static function files(String $from = '', Array $paths) : Array {

        $exists = [];
        // dd($paths);
        if( strlen($from) && count($paths) ){
            
            foreach($paths as $name){

                $filename = "default.webp";

                foreach(self::image_formats() as $ext){
                    $path = Storage::disk('store')->path("{$from}/".env('APP_STORAGE')."/{$name}.{$ext}");
                    // dd($path);
                    if( file_exists($path) ){
                        $filename = "{$name}.{$ext}";
                        break;
                    }
                }
                
                $image = asset("storage/{$from}/".env('APP_STORAGE')."/{$filename}");

                if( !in_array($image, $exists) ) array_push($exists, $image);

            }

        }
        
        // dd($exists);
        return $exists;
    }

    public static function image_formats(){
        
        return [ 'webp', 'jpg', 'jpeg', 'png' ];
        
    }

}
