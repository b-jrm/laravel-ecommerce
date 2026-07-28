<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\Storage;

use App\Models\Product as ModelProduct;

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

trait Product
{
    
    public static function gallery(Array $filter) : Array {

        $limit = 12; // Limite de imagenes por producto
        $positions = [];
        $gallery = [];

        if( count($filter) && 
            (isset($filter['product_id']) || isset($filter['sku'])) 
        ){

            // dd($filter);

            $product = ModelProduct::select('sku', 'images');

            if( isset($filter['product_id']) )
                $product->where('products.product_id',$filter['product_id']);

            if( isset($filter['sku']) )
                $product->where('products.sku',$filter['sku']);
            
            $product = $product->first();

            // dd($product);

            if( !is_null($product) ){

                if( strlen($product->images) ){
                    if( strpos($product->images, '|') ) $positions = explode('|', $product->images);
                    else if(is_numeric($product->images)) $positions = [ $product->images ];
                }

                // dd($positions);

                if(count($positions)){
                    asort($positions);
                    $pushed = 0;
        
                    $formats = self::image_formats();
        
                    foreach($positions as $position){
        
                        $ext = '';
                        $nameImage = "{$product->sku}-{$position}";

                        // dd($formats);
                        
                        foreach($formats as $extension){
                            $path = Storage::disk('store')->path("products/".env('APP_STORAGE')."/{$nameImage}.{$extension}");
                            // dd(file_exists($path));
                            if( file_exists($path) ){
                                $ext = $extension;
                                $nameImage .= ".{$ext}";
                                break;
                            }
                        }
                        
                        if( !strlen($ext) ) $nameImage = "default.webp";
                        // dd($nameImage);
                        
                        $image = asset("storage/products/".env('APP_STORAGE')."/{$nameImage}"); // Image Path
                        // dd($image);
                        if( !in_array($image, $gallery) ) $gallery[$pushed] = $image;

                        if(is_numeric($limit) && count($gallery) === $limit) break;

                        $pushed++;
                        
                    }
                }else{
                    $gallery[0] = asset("storage/products/".env('APP_STORAGE')."/default.webp");
                }

            }

        }
        
        // dd($gallery);
        return $gallery;
    }

    public static function image_formats(){
        
        return [ 'webp', 'jpg', 'jpeg', 'png' ];
        
    }

}
