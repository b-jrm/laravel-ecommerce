<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
// $data = ['nombre' => 'Ejemplo', 'estado' => 'activo'];
// // Guarda en storage/app/json/archivo.json
// Storage::put('json/archivo.json', json_encode($data, JSON_PRETTY_PRINT));

use Illuminate\Support\Facades\File;
// $path = storage_path('app/data.json');
// $data = ['key' => 'value'];
// File::put($path, json_encode($data));

class Treatment {

    private static $data;
    private static $type;

    // protected static function prepare($data){
    //     self::$type = gettype($data);
    //     self::$data = $data;
    // }

    public static function categories(Array &$categories, $data, Array $alias, String $prefix = ''){

        // self::prepare($data);

        // echo "<br><br>-------------------------------------------------------------------------------";
        // echo "<br>**Treatment::categories()";
        // echo "<pre>data: ".print_r($data, true);
        // dd($alias);

        // $max_key = ( (count($categories)) ? max(array_keys($categories)) : 0 ) + 1;
        // echo "<br>max_key: {$max_key}";

        foreach( $data as $key => $value ){
            // $id = $name = $sub = null;

            // echo "\nvalue: ".json_encode($value);
            foreach($value as $index => $category){

                if( is_array( $category ) ){

                    // echo "\n<br>ARRAY ({$level}):";
                    // echo "\n<br>ARRAY ({$level}): => {$index} ".json_encode($alias);
                    // echo "\n<br>--------alias[index: {$index}]: ".json_encode($alias[$index]);
                    // echo "\n<br>--------category[{$key}]: ".json_encode($categories[$key]);

                    // if( !empty($alias[$index]) ){
                        // $categories[$key]['list'] = [];
                        self::categories($categories[$key], $category, $alias[$index], $prefix, $key);
                    // }

                }else{
                    // echo "\nSTRING:";
                    // echo "\nalias[index: {$index}]: ".gettype($alias[$index])." ".json_encode($alias[$index]);

                    // echo "\n<br>STRING ({$level}): => {$index} ".json_encode($alias);

                    if( isset($alias[$index]) )
                        $categories[$key][$alias[$index]] = ( (strlen($prefix) && $alias[$index] === 'id') ? $prefix."-[{$category}]" : $category);
                    
                }

            }

        }

        // dd($categories);

    }

    public static function urlText($text){
        $text = rawurldecode($text);
        return htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), $text), ENT_QUOTES);
    }

}