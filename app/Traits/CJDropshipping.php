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

use App\Traits\Exchangerate;

class CJDropshipping {

    /**
     * HTTP Methods
     */
    const PATH_TOKEN_JSON    = 'CJD/Token.json';

    const HTTP_METHOD_GET    = 'GET';
    const HTTP_METHOD_POST   = 'POST';
    const HTTP_METHOD_PUT    = 'PUT';
    const HTTP_METHOD_DELETE = 'DELETE';
    const HTTP_METHOD_HEAD   = 'HEAD';
    const HTTP_METHOD_PATCH   = 'PATCH';

    private static $userKey = "CJ5211046";
    private static $passKey = "f133b018c3e044a6ad2ae550b6a09fad";
    // private static $apiKey = "";
    private static $apiKey = "CJ5211046@api@f133b018c3e044a6ad2ae550b6a09fad";

    protected static $urlbase = "https://developers.cjdropshipping.com";
    protected static $apiVersion = "api2.0";
    protected static $version = "v1";
    
    protected static $typeauth = "Bearer"; // HTTP Authorization Type Auth
    protected static $openIdToken = ""; // Unique Id Open Token
    protected static $requestIdToken = ""; // Unique Id Request Token
    protected static $token = ""; // Key Access Token
    protected static $expired_access_token = ""; // Expired Access Token
    protected static $refresh_token = ""; // Key Refresh Token
    protected static $expired_refresh_token = ""; // Expired Refresh Token

    protected static $url;
    protected static $log;
    protected static $method;
    protected static $statement;
    protected static $headers;
    protected static $body;
    protected static $error = [];

    public static function getCategories(Array $filter = []){

        try{

            self::verifyToken();
            
            self::$log = "\n\n** CJDropshipping::getCategories()";
            
            self::$method = "GET";

            // if( count($filter) ) self::$body = $filter;
            // self::$body = array(
            //     "categoryFirstName" => self::$apiKey,
            // );

            // self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/product/getCategory".( (count($filter)) ? "?".http_build_query($filter) : "" );

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                'CJ-Access-Token: '.self::$token,
            ];

            $execute = self::exec_curl();

            $categories = array();

            // dd($execute['response']['success']);

            if( $execute['response']['success'] ){

                foreach( $execute['response']['data'] as $index => $category ){
                    $catFirst = new \stdClass;
                    $catFirst->id = "CJ-[{$category['categoryFirstId']}]";
                    $catFirst->name = $category['categoryFirstName'];

                    if( isset($category['categoryFirstList']) ){
                        $catFirst->list = [];
                        foreach( $category['categoryFirstList'] as $key => $item ){

                            $catSecond = new \stdClass;
                            $catSecond->id = "CJ-[{$item['categorySecondId']}]";
                            $catSecond->name = $item['categorySecondName'];
                            
                            if( isset($item['categorySecondList']) ){
                                $catSecond->list = [];
                                foreach( $item['categorySecondList'] as $i => $subitem ){
                                    $catThree = new \stdClass;
                                    $catThree->id = "CJ-[{$subitem['categoryId']}]";
                                    $catThree->name = $subitem['categoryName'];
                                    $catSecond->list[] = $catThree;
                                    unset($catThree);
                                }
                            }

                            $catFirst->list[] = $catSecond;

                        }

                    }

                    $categories[] = $catFirst;
                }

            }

            // dd($categories);

            return $categories;

        }catch(Exception $e){

            // self::$log .= "\nException::getCategories() => ".$e->getMessage();
            return json_encode([ 'exception' => $e->getMessage() ]);
        }


    }
    
    public static function getProduct(Array $filters = []) : Object {

        try{

            self::verifyToken();
            
            self::$log = "\n\n** CJDropshipping::getProduct()";
            
            self::$method = "GET";

            // self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);

            $query = [];
            foreach($filters as $name => $filter){
                $query[$name] = $filter;
            }
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/product/query?".http_build_query($query);

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                'CJ-Access-Token: '.self::$token,
            ];

            $execute = self::exec_curl();

            $product = new \stdClass;

            // dd($execute['response']['data']);

            if( $execute['response']['success'] ){

                $data = $execute['response']['data'];

                $product->id = "CJ-[{$data['pid']}]";
                $product->name = $data['productNameEn'];
                $product->sku = $data['productSku'];
                $product->units = $data['productUnit']?? 1;
                $product->image = $data['bigImage'];
                $product->gallery = $data['productImageSet'];
                $product->weight = $data['productWeight'];
                $product->packingWeight = $data['packingWeight'];
                $product->type = $data['productType'];

                // Category
                if( isset($data['categoryName']) ){
                    $product->category = new \stdClass;
                    $product->category->id = $data['categoryId'];
                    $product->category->name = $data['categoryName'];
                }

                // Entry
                if( isset($data['entryCode']) ){
                    $product->entry = new \stdClass;
                    $product->entry->code = $data['entryCode'];
                    // $product->entry->name = $data['entryName']; // Country China
                    $product->entry->name = $data['entryNameEn'];
                }

                // Material
                if( isset($data['materialKeySet']) && is_array($data['materialKeySet']) ){
                    $product->material = [];
                    foreach($data['materialKeySet'] as $key => $material){
                        $temp = new \stdClass;
                        $temp->{$data['materialKeySet'][$key]} = $data['materialNameEnSet'][$key];
                        $product->material[] = $temp;
                        unset($temp);
                    }
                }

                // Packing
                if( isset($data['packingKeySet']) && is_array($data['packingKeySet']) ){
                    $product->packing = [];
                    foreach($data['packingKeySet'] as $key => $material){
                        $temp = new \stdClass;
                        $temp->{$data['packingKeySet'][$key]} = $data['packingNameEnSet'][$key];
                        $product->packing[] = $temp;
                        unset($temp);
                    }
                }

                $product->price = Exchangerate::converter((float)$data['sellPrice'], 'USD', env('CONF_CURRENCY'));
                $product->sug_price = Exchangerate::converter((float)$data['suggestSellPrice'], 'USD', env('CONF_CURRENCY'));
                $product->sourceFrom = $data['sourceFrom'];
                $product->description = $data['description'];
                // $product->status = $data['addMarkStatus'];
                $product->status = $data['status'];
                $product->video = $data['productVideo'];
                // $product->listedNum = $data['listedNum'];
                // $product->supplierName = $data['supplierName'];
                // $product->supplierId = $data['supplierId'];
                // $product->customizationVersion = $data['customizationVersion'];
                // $product->customizationJson1 = $data['customizationJson1'];
                // $product->customizationJson2 = $data['customizationJson2'];
                // $product->customizationJson3 = $data['customizationJson3'];
                // $product->customizationJson4 = $data['customizationJson4'];
                // $product->isTestProduct = $data['isTestProduct']; // true/false

                // Variants
                if( isset($data['variants']) && is_array($data['variants']) ){
                    $product->variants = [];
                    foreach($data['variants'] as $key => $variant){
                        $temp = new \stdClass;
                        $temp->id = $variant['vid'];
                        $temp->key = $variant['variantKey'];
                        $temp->parent = $variant['pid'];
                        $temp->name = $variant['variantNameEn'];
                        $temp->image = $variant['variantImage'];
                        $temp->sku = $variant['variantSku'];
                        $temp->unit = $variant['variantUnit']?? 1;
                        $temp->length = $variant['variantLength'];
                        $temp->width = $variant['variantWidth'];
                        $temp->height = $variant['variantHeight'];
                        $temp->volume = $variant['variantVolume'];
                        $temp->weight = $variant['variantWeight'];
                        $temp->price = $variant['variantSellPrice'];
                        $temp->sug_price = $variant['variantSugSellPrice'];
                        // $temp->standard = $variant['variantStandard'];
                        // $temp->combineNum = $variant['combineNum'];
                        // $temp->inventoryNum = $variant['inventoryNum'];
                        // $temp->combineVariants = $variant['combineVariants'];
                        // $temp->inventories = $variant['inventories'];
                        
                        $product->variants[] = $temp;
                        unset($temp);
                    }
                }

                // Adiconales personalizados
                // $product->length = $data['length'];
                // $product->width = $data['width'];
                // $product->height = $data['height'];
                // $product->volume = $data['volume'];
                // $product->weight = $data['weight'];

                $product->measure = new \stdClass;
                $product->measure->symbol = "cm";

                unset($data);

            }

            // dd($product);

            return $product;

        }catch(Exception $e){

            // self::$log .= "\nException::getCategories() => ".$e->getMessage();
            return json_encode([ 'exception' => $e->getMessage() ]);
        }


    }

    public static function getProducts(Array $filters = []) : Array {

        try{

            self::verifyToken();
            
            self::$log = "\n\n** CJDropshipping::getProducts()";
            
            self::$method = "GET";

            // self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);
            $page = rand(1,20);
            $query = [
                'size' => '20',
                'page' => $page,
            ];
            foreach($filters as $name => $filter){
                $query[$name] = $filter;
            }
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/product/list?".http_build_query($query);

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                'CJ-Access-Token: '.self::$token,
            ];

            $execute = self::exec_curl();

            $products = array();

            // dd($execute['response']);

            if( $execute['response']['success'] ){

                foreach( $execute['response']['data']['list'] as $index => $product ){

                    $temp = new \stdClass;
                    $temp->id = "CJ-[{$product['pid']}]";
                    $temp->name = $product['productNameEn'];
                    // $temp->name = mb_convert_encoding($product['productNameEn'], "UTF-8", "UTF-8, ISO-8859-1, Windows-1252");
                    $temp->sku = $product['productSku'];
                    $temp->units = 1;
                    $temp->price = $product['sellPrice'];
                    $temp->type = $product['productType'];
                    $temp->image = $product['productImage'];
                    $temp->status = $product['saleStatus'];

                    // Shipping
                    $temp->freeShipping = $product['isFreeShipping'];
                    $temp->countriesShipping = $product['shippingCountryCodes']; // Array Codes Countries [ US, CN, etc ]

                    if( isset($product['categoryName']) ){
                        $temp->category = new \stdClass;
                        $temp->category->id = $product['categoryId'];
                        $temp->category->name = $product['categoryName'];
                    }

                    $products[] = $temp;
                    unset($temp);
                    
                }

            }

            // dd($products);

            return $products;

        }catch(Exception $e){

            // self::$log .= "\nException::getCategories() => ".$e->getMessage();
            return json_encode([ 'exception' => $e->getMessage() ]);
        }


    }

    public static function getProductsV2(Array $filters = []) : Array {

        try{

            self::verifyToken();
            
            self::$log = "\n\n** CJDropshipping::getProductsV2()";
            
            self::$method = "GET";

            // self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);
            $page = rand(1,20);
            $query = [
                'size' => '20',
                'page' => $page,
            ];
            foreach($filters as $name => $filter){
                $query[$name] = $filter;
            }
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/product/listV2?".http_build_query($query);

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                'CJ-Access-Token: '.self::$token,
            ];

            $execute = self::exec_curl();

            $products = array();

            // dd($execute['response']);

            if( $execute['response']['success'] ){

                foreach( $execute['response']['data']['content'][0]['productList'] as $index => $product ){

                    $temp = new \stdClass;
                    $temp->id = "CJ-[{$product['id']}]";
                    $temp->name = $product['nameEn'];
                    $temp->sku = $product['sku'];
                    $temp->units = 1;
                    $temp->price_original = $product['sellPrice'];
                    $sellPrice = $product['sellPrice'];
                    if( !empty($product['nowPrice']) ){
                        if( is_numeric(strpos($product['nowPrice'], '-')) ){
                            $sellPrice = explode('-', $product['nowPrice']);
                            $sellPrice = ( isset($sellPrice[1]) ? $sellPrice[1] : $sellPrice[0] );
                        }else 
                            $sellPrice = $product['nowPrice'];
                    }else{
                        if( is_numeric(strpos($product['sellPrice'], '--')) ){
                            $sellPrice = explode('--', $product['sellPrice']);
                            $temp->separate_price = $sellPrice;
                            $sellPrice = ( isset($sellPrice[1]) ? $sellPrice[1] : $sellPrice[0] );
                        }else 
                            $sellPrice = $product['nowPrice'];
                    }
                    $sellPrice = trim($sellPrice);

                    $temp->price = $sellPrice;
                    $temp->nowprice = $product['nowPrice'];
                    $temp->type = $product['productType'];
                    $temp->image = $product['bigImage'];
                    $temp->status = $product['autStatus'];

                    if( isset($product['category']) ){
                        $temp->category = new \stdClass;
                        $temp->category->id = $product['categoryId'];
                        $temp->category->id = $product['categoryName'];
                    }

                    $products[] = $temp;
                    unset($temp);
                    
                }

            }

            // dd($products);

            return $products;

        }catch(Exception $e){

            // self::$log .= "\nException::getCategories() => ".$e->getMessage();
            return json_encode([ 'exception' => $e->getMessage() ]);
        }


    }

    public static function verifyToken() : void {
    
        $token = Storage::get(self::PATH_TOKEN_JSON);

        $token = json_decode($token, true);

        // dd($token);

        if( !empty($token) ){
            
            self::$log .= "\nFile Token (type: ".gettype($token)."): ".print_r($token, true);

            // Exists File Token

            if( $token['result'] && !empty($token['data']) ){

                /*
                    // Example OK Token.json
                   {
                        "code": 200,
                        "result": true,
                        "message": "Success",
                        "data": {
                            "openId": 33291,
                            "accessToken": "API@CJ5211046@CJ:eyJhbGciOiJIUzI1NiJ9.eyJqdGkiOiIzMzI5MSIsInR5cGUiOiJBQ0NFU1NfVE9LRU4iLCJzdWIiOiJicUxvYnFRMGxtTm55UXB4UFdMWnl2R2hUamdvb21BMnZjWXNmZUtFZDdlVE5yVERld2JNN0NpSE92SlIxTnpsd1NBUDJoc0IrRGtOTm5nYVhaTWY0T2ZwdFcrVE5iVktQU1NJOGQ5eFVrQk0wQStCQTNtZVR3em5qa3h5Y1hOMEd0dURHVEQySkttaHY2RWNoQllxRG9CeUErR2lWQS9hR1I4dEhPSDdrdmpIYjh1alFiVGRnbk8yTVYvUWhPSGtlK1ZMOHQxMlM2SERaZ2Fjcis5ZUdvL2JOd2lnMTFXVi9DaVdGVllkWUQ0RHdCYXFTWTkvK1dzaFFsOGZhSG5MTG9nY2I0cU1jYUJiakYvWmtxdUQ1bENHSHlROExvc2Y3eVBuVGNHRTBJbFdFaEZrdGRDWGVhZitlQnZaUHpYTyIsImlhdCI6MTc3MzExMTQ2MH0.X5v19FezA-Q0zJWYHQHvL6SX5wR8RQGBm3DX2GFYstE",
                            "accessTokenExpiryDate": "2026-03-25T02:57:40+08:00",
                            "refreshToken": "API@CJ5211046@CJ:eyJhbGciOiJIUzI1NiJ9.eyJqdGkiOiIzMzI5MSIsInR5cGUiOiJSRUZSRVNIX1RPS0VOIiwic3ViIjoiYnFMb2JxUTBsbU5ueVFweFBXTFp5dkdoVGpnb29tQTJ2Y1lzZmVLRWQ3ZVROclREZXdiTTdDaUhPdkpSMU56bFJnY3ljaE1RNG5xKzllVGZvVmVzMXJtZVErRzlodXR6OXRicnk0RHZ2QmxNMEErQkEzbWVUd3puamt4eWNYTjBHdHVER1REMkpLbWh2NkVjaEJZcURvQnlBK0dpVkEvYUdSOHRIT0g3a3ZqSGI4dWpRYlRkZ25PMk1WL1FoT0hrZStWTDh0MTJTNkhEWmdhY3IrOWVHby9iTndpZzExV1YvQ2lXRlZZZFlENER3QmFxU1k5LytXc2hRbDhmYUhuTExvZ2NiNHFNY2FCYmpGL1prcXVENWxDR0h5UThMb3NmN3lQblRjR0UwSWxXRWhGa3RkQ1hlYWYrZUJ2WlB6WE8iLCJpYXQiOjE3NzMxMTE0NjB9.J0B_TgBB4njSAw97EN_v6nDpACSOriec78ZJ6YxX3sc",
                            "refreshTokenExpiryDate": "2026-09-06T02:57:40+08:00",
                            "createDate": "2026-03-10T02:57:40+08:00"
                        },
                        "requestId": "0cb8311a10eb4032abaccdb6d1a7988f",
                        "success": true
                    }
                */

                // Format Date Expired Example => "2026-03-25T02:57:40+08:00";

                $now = date('Y-m-d H:i:s');
                $date = explode("T", $token['data']['accessTokenExpiryDate']);
                $hour = explode("+", $date[1])[0];

                // Datetime Expired Access Token
                $expired = date("Y-m-d H:i:s", strtotime($date[0]." ".$hour));
                // Validate Datetime Expired Access Token
                if( date( 'Y-m-d H:i:s', strtotime($expired) ) > $now ){
                    // Token Success
                    self::$token = $token['data']['accessToken'];
                    self::$expired_access_token = $expired;
                }else{
                    // Expired Token --> Use Refresh Token
                    $date = explode("T", $token['data']['refreshTokenExpiryDate']);
                    $hour = explode("+", $date[1])[0];

                    // Datetime Expired Refresh Token
                    $expired = date("Y-m-d H:i:s", strtotime($date[0]." ".$hour));

                    if( date( 'Y-m-d H:i:s', strtotime($expired) ) > $now ){

                        self::$refresh_token = $token['data']['refreshToken'];
                        self::$expired_refresh_token = $expired;
                        self::refreshToken();
                    
                    }else self::generateToken();

                }

            }

            return;
        }

        self::generateToken();

        if( empty(self::$token) )
            throw new InvalidArgumentException('The token is invalid.', InvalidArgumentException::INVALID_GRANT_TYPE);
        

    }

    public static function generateToken() : void 
    {

        try{
            
            self::$log = "\n\n** CJDropshipping::generateToken()";
            
            self::$method = "POST";

            self::$body = array(
                "apiKey" => self::$apiKey,
            );

            self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/authentication/getAccessToken";

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                // 'Authorization: '.self::$typeauth.' '.self::$token,
            ];

            $execute = self::exec_curl();

            // dd($execute['response']);

            // success => true/false
            if( $execute['response']['success'] ){

                self::$token = $execute['response']['data']['accessToken'];
                self::$expired_access_token = $execute['response']['data']['accessTokenExpiryDate'];
                self::$refresh_token = $execute['response']['data']['refreshToken'];
                self::$expired_refresh_token = $execute['response']['data']['refreshTokenExpiryDate'];
                self::$requestIdToken = $execute['response']['requestId'];
                self::$openIdToken = $execute['response']['data']['openId'];

                Storage::put(self::PATH_TOKEN_JSON, json_encode($execute['response'], JSON_PRETTY_PRINT));

            }

            // return $execute['response'];

        }catch(Exception $e){

            self::$log .= "\nException::generateToken() => ".$e->getMessage();
            // return json_encode([ 'exception' => $e->getMessage() ]);
        }

    }

    public static function refreshToken() : void 
    {

        try{
            
            self::$log = "\n\n** CJDropshipping::refreshToken()";
            
            self::$method = "POST";

            self::$body = array(
                "refreshToken" => self::$refresh_token,
            );

            self::$log .= "\nbody => (type ".gettype(self::$body)."): ".print_r(self::$body, true);
            
            self::$url = self::$urlbase."/".self::$apiVersion."/".self::$version."/authentication/refreshAccessToken";

            self::$headers = [
                // 'Accept: application/json',
                'Content-Type: application/json',
                // 'Authorization: '.self::$typeauth.' '.self::$token,
            ];

            $execute = self::exec_curl();

            // dd($execute['response']);

            // success => true/false
            if( $execute['response']['success'] ){

                self::$token = $execute['response']['data']['accessToken'];
                self::$expired_access_token = $execute['response']['data']['accessTokenExpiryDate'];
                self::$refresh_token = $execute['response']['data']['refreshToken'];
                self::$expired_refresh_token = $execute['response']['data']['refreshTokenExpiryDate'];
                self::$requestIdToken = $execute['response']['requestId'];
                self::$openIdToken = $execute['response']['data']['openId'];

                Storage::put(self::PATH_TOKEN_JSON, json_encode($execute['response'], JSON_PRETTY_PRINT));

            }

            // return $execute['response'];

        }catch(Exception $e){

            self::$log .= "\nException::generateToken() => ".$e->getMessage();
            // return json_encode([ 'exception' => $e->getMessage() ]);
        }

    }

    private static function exec_curl(){

        self::$log .= "\n\n** exec_curl()";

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
        
        self::setLog("cjdropshipping_".date('Ymd').".txt");

        curl_close($curl);

        return [ 'response' => $response, 'debug' => self::$log ];

    }

    private static function setLog($file, $write = 'a+'){

        $text = date('Y-m-d H:i:s') . ' | ' . $_SERVER['HTTP_HOST'] . ' | ' . $_SERVER['PHP_SELF'] . "\n" . self::$log . "\n\n";
        Storage::put('logs/'.$file, $text);

		// $directory = 'storage/app/';
		// $file = $directory . $file;
		// $text = date('Y-m-d H:i:s') . ' | ' . $_SERVER['HTTP_HOST'] . ' | ' . $_SERVER['PHP_SELF'] . "\n" . self::$log . "\n\n";
		// $filelog = fopen($file, $write);
		// fwrite($filelog, $text);
		// fclose($filelog);
		
        // if (fileowner($file) == 0) {
		// 	chown($file, 'www-data');
		// 	chmod($file, 0660);
		// }
	}

    
}