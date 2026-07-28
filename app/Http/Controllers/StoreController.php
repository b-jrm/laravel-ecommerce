<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Cart_item;
use App\Models\Cart_item_discount;
use App\Models\Cart_item_provider;
use App\Models\Cart_item_tax;
use App\Models\User;

use App\Models\Document;
use App\Models\Country;

use App\Models\Information_address;
use App\Models\Information;
use App\Models\Address;
use App\Models\Provider;

use App\Traits\Places;
use App\Traits\CJDropshipping;
use App\Traits\Exchangerate;
use App\Traits\Geolocation;
use App\Traits\Treatment;

use App\Traits\Product as TraitProduct;

class StoreController extends Controller
{

    use Places, TraitProduct;

    protected $template = 'templates.ecommerce';

    protected $hash;

    public function home(): View
    {
        // dd(Places::cities());
        // $converterCurrency = Exchangerate::converter(3, "USD", "COP");
        // dd($converterCurrency);

        $location = Geolocation::location();
        // dd($location);

        $categories = array();
        // dd(public_path('assets/banners').' => '.storage_path('app/banners'));
        // $DBCategories = Category::all();

        // $CJCategories = CJDropshipping::getCategories();

        // // dd($CJCategories);

        // // Categories from CJDropshipping
        // if( !empty($CJCategories['data']) ){
        //     Treatment::categories($categories, $CJCategories['data'], [
        //         'categoryFirstId' => 'id', 
        //         'categoryFirstName' => 'name', 
        //         'categoryFirstList' => [
        //             'categorySecondId' => 'id',
        //             'categorySecondName' => 'name',
        //             'categorySecondList' => [
        //                 'categoryId' => 'id',
        //                 'categoryName' => 'name',
        //             ]
        //         ]
        //     ]);
        // }

        // dd($categories);

        return view("{$this->template}.home");
    }

    public function categories($category_name): View
    {
        $products = [];
        $DBproducts = Product::query()
                    ->select(
                            'products.product_id AS id', 'products.sku',
                            'products.name', 'products.images',
                            'products.price', 'products.category_id',
                            'products.units',
                            'categories.name AS category_name',
                            DB::raw("CONCAT('/p/',products.name) AS link")
                        )
                        ->distinct('name')
                        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
                        ->where('products.price', '>', 0)
                        ->where('products.active', 1)
                        ->when(strlen($category_name) > 0, function ($query) use ($category_name) {
                            $query->where("categories.category_id",$category_name);
                        })
                    ->get();
        
        if(count($DBproducts)){
            foreach($DBproducts as $DBproduct){
                $product = new \stdClass;

                $product->id = $DBproduct->id;
                $product->sku = $DBproduct->sku;
                $product->name = $DBproduct->name;
                $product->price = $DBproduct->price;
                $product->units = $DBproduct->units;
                $DBproduct->gallery = TraitProduct::gallery(['sku' => $DBproduct->sku]);
                if(count($DBproduct->gallery)) $DBproduct->image = $DBproduct->gallery[0];
                $product->category_name = $DBproduct->category_name;
                $product->category = new \stdClass;

                $products[] = $product;
                unset($product);
            }
        }

        // Provider's Category Products
        $CJproducts = CJDropshipping::getProductsV2([ 'categoryName' => $category_name ]); // [ 'categoryId' => "D9E66BF8-4E81-4CAB-A425-AEDEC5FBFBF2" ]
        // dd($CJproducts);

        if(count($CJproducts)){
            foreach($CJproducts as $CJproduct){
                $product = new \stdClass;

                $product->id = $CJproduct->id;
                $product->sku = $CJproduct->sku;
                $product->name = $CJproduct->name;
                $product->price = $CJproduct->price;
                $product->units = $CJproduct->units;
                $product->image = $CJproduct->image;
                $product->category_name = $category_name;
                $product->category = new \stdClass;

                $product->category->name = $category_name;
                // $product->link = $CJproduct->link;

                if( count((array)$product) ){
                    $products[] = $product;
                    unset($product);
                }
            }
        }

        if(!count($products)) $products = 'Not found products from category '.$category_name;

        // dd($products);
        // dd(DB::getQueryLog());

        return view("{$this->template}.categories", compact('products'));
        
    }

    public function product($name): View
    {

        // Validar si es un ID de CJDropshipping
        // $is_cjd = preg_match('/^CJ\-\\[.*?\\]$/i', $name, $matches);

        $name = urldecode($name);

        $product = new \stdClass;

        if( is_numeric(strpos($name, 'CJ-[')) ){
            // CJDropshipping
            $name = substr( substr($name, 0, -1), 4 ); // Quitar caracteres CJ-[***]
            $product = CJDropshipping::getProduct([ 'pid' => $name ]);
        }else{
            $product = Product::where('name',$name)->where('active', 1)->first();
            if(is_null($product)) $product = 'Not found '.$name;
            else{
                $product->id = $product->product_id;
                $product->gallery = TraitProduct::gallery(['sku' => $product->sku]);
                if(count($product->gallery)) $product->image = $product->gallery[0];
            }
        }

        /*
            $id = "CJ-[1738843939wrfwdf34]";
            $patron = "/^CJ\-\\[.*?\\]$/i";

            $url = "http://www.php.net/index.html";
            preg_match('@^(?:CJ-//)?([^/]+)$@i', $url, $matches);

            // preg_match($patron, $id, $matches);

            echo "\nmatches: " . print_r($matches, true);
        */
        

        // dd($product);

        return view("{$this->template}.product", compact('product'));
    }

    public function search($cat, $name)
    {
        // DB::enableQueryLog();

        $products = Product::query()
                    ->select(
                            'products.product_id AS id', 'products.sku', 'products.name', 'categories.name AS category_name',
                            DB::raw("CONCAT('/p/',products.name) AS link"),
                        )
                        ->distinct('name')
                        ->join('categories', 'products.category_id', '=', 'categories.category_id')
                        ->where('products.name', 'like', "%{$name}%")
                        ->where('products.active', 1)
                        ->where('categories.active', 1)
                        ->when($cat > 0, function ($query) use ($cat) {
                            $query->where("categories.category_id",$cat);
                        })
                    ->get();

        // parent::stop($products);

        if(count($products)){
            foreach($products as $product){
                $product->gallery = TraitProduct::gallery(['sku' => $product->sku]);
                if(count($product->gallery)) $product->image = $product->gallery[0];
            }
        }
        // dd($products);
        // dd(DB::getQueryLog());

        return parent::apiResponse($products);
    }

    public function searching($cat, $text)
    {
        // DB::enableQueryLog();

        $products = Product::query()
                    ->select(
                            'products.product_id AS id', 'products.sku',
                            'products.name', 'products.images',
                            'products.price', 'products.category_id',
                            'products.units',
                            'categories.name AS category_name',
                            DB::raw("CONCAT('/p/',products.name) AS link")
                        )
                        ->distinct('name')
                        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
                        ->where('products.name', 'like', "%{$text}%")
                        ->where('products.price', '>', 0)
                        ->where('products.active', 1)
                        ->when($cat > 0, function ($query) use ($cat) {
                            $query->where("categories.category_id",$cat);
                        })
                    ->get();

        // dd($products);

        // if(!count($products)) $products = 'Not found '.$text;
        if(count($products)){
            foreach($products as $product){
                $product->category_name = $product->category->name;
                $product->gallery = TraitProduct::gallery(['sku' => $product->sku]);
                if(count($product->gallery)) $product->image = $product->gallery[0];
            }
        }
        // dd($products);
        // dd(DB::getQueryLog());

        return view("{$this->template}.categories", compact('products', 'text'));
    }

    public function assignCart(Request $request){


        // dd($request->all());

        if( !isset($request->key) ){
            $this->hash = Str::replace('/', '', Hash::make(Str::random(10)));
            $last_use = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s').'- 1 month'));
            $cart = Cart::where('updated_at', '<', $last_use)->orderBy('updated_at')->first();
            if(empty($cart))
                $cart = Cart::create(['bridge' => $this->hash]);
            else{
                $cart->bridge = $this->hash;
                $cart->save();
                // Items
                $cart_items = Cart_item::where('cart_id', $cart->cart_id)->get();
                if( !empty($cart_items) ){
                    foreach($cart_items as $cart_item){
                        $cart_item->active = 0;
                        $cart_item->save();

                        // Discounts by Item
                        $cart_items_discounts = Cart_item_discount::where('cart_item_id', $cart_item->cart_item_id)->get();
                        if( !empty($cart_items_discounts) ){
                            foreach($cart_items_discounts as $cart_item_discount){
                                $cart_item_discount->active = 0;
                                $cart_item_discount->save();
                            }
                        }

                        // Taxes by Item
                        $cart_items_taxes = Cart_item_tax::where('cart_item_id', $cart_item->cart_item_id)->get();
                        if( !empty($cart_items_taxes) ){
                            foreach($cart_items_taxes as $cart_item_tax){
                                $cart_item_tax->active = 0;
                                $cart_item_tax->save();
                            }
                        }

                    }
                }

                // Provider´s Items
                $cart_items_providers = Cart_item_provider::where('cart_id', $cart->cart_id)->get();
                if( !empty($cart_items_providers) ){
                    foreach($cart_items_providers as $cart_item_provider){
                        $cart_item_provider->active = 0;
                        $cart_item_provider->save();
                    }
                }
            }
        }else{
            $cart = Cart::where('bridge', $request->key)->first();
        }

        if(!empty($cart)){

            $request->session()->put('cart', $cart->bridge);

            $items = Cart_item::where('cart_id',$cart->cart_id)->where('active', 1)->get();
            if( count($items) ){
                foreach($items as $i => $item){
                    $item->active = 0; // Inactive
                    $item->save();
                }
            }
            
        }

        return parent::apiResponse([ 'key' => $this->hash ]);

    }

    public function subOrAdd(Request $request){

        // dd($request->all());
        $indicted = false;
        if( isset($request->key) ){

            $cart = Cart::where('bridge', $request->key)->first();

            if(!empty($cart)){

                if( is_numeric(strpos($request->product['id'], 'CJ-[')) ){
                    // CJDropshipping
                    // $product_id = substr( substr($request->product['id'], 0, -1), 4 ); // Quitar caracteres CJ-[***]
                    $item = Cart_item_provider::where('cart_id', $cart->cart_id)->where('product_legado_id',$request->product['id'])->first();
                }else
                    $item = Cart_item::where('cart_id', $cart->cart_id)->where('product_id',$request->product['id'])->first();
                // dd($item);
                if( !empty($item) ){

                    if($request->product['quantity'] > 0){
                        if($item->active === 0){
                            $item->active = 1;
                            $item->quantity = $request->product['quantity'];
                        }else{
                            if($request->product['mode'])
                                $item->quantity += $request->product['quantity'];
                            else
                                $item->quantity -= $request->product['quantity'];
                        }
                    }else{
                        // Remove Item From Cart
                        $item->quantity = 0;
                        $item->active = 0;
                    }

                    // $indicted = $item->cart_item_id;
                    $indicted = true;
                    $item->save();
                }else{
                    if( is_numeric(strpos($request->product['id'], 'CJ-[')) ){
                        // dd($request->product);
                        $provider = Provider::select('provider_id AS id')->where('name', 'CJDropshipping')->where('active', 1)->first();
                        // dd($product_id);
                        $add = Cart_item_provider::create([
                            'cart_id' => $cart->cart_id,
                            'provider_id' => ($provider->id?? 0),
                            'provider_name' => 'CJDropshipping',
                            'product_legado_id' => $request->product['id'],
                            'name' => $request->product['name'],
                            'sku' => $request->product['sku'],
                            'upc' => ($request->product['upc']?? $request->product['sku']),
                            'image' => $request->product['image'],
                            'price' => $request->product['price'],
                            'quantity' => $request->product['quantity']
                        ]);

                    }else{
                        $add = Cart_item::create([
                            'cart_id' => $cart->cart_id,
                            'product_id' => $request->product['id'],
                            'quantity' => $request->product['quantity']
                        ]);
                    }

                    // dd($add);
                    
                    // $indicted = ((!empty($add)) ? $cart->cart_id : 0);
                    $indicted = (!empty($add));
                }
            }
        }

        // if($indicted){
        //     $indicted = Cart_item::select('name')
        // }

        return $indicted;

    }

    public function syncCart(Request $request){

        $products = [];
        if( isset($request->key) ){

            $cart = Cart::where('bridge', $request->key)->first();

            if(!empty($cart)){

                // Database's Products
                $DBProducts = Cart_item::select(
                            'products.product_id AS id',
                            'carts_items.quantity',
                            'products.sku',
                            'products.name',
                            'products.price',
                            'products.images',
                            'products.active',
                            DB::raw("CONCAT('/p/',products.name) AS link")
                        )
                        ->join('products', 'carts_items.product_id', '=', 'products.product_id')
                        ->where('carts_items.cart_id', $cart->cart_id)
                        ->where('carts_items.active', 1)
                        ->where('carts_items.quantity', '>', 0)
                        ->where('products.active', 1)
                        ->get();
                
                if(count($DBProducts)){
                    foreach($DBProducts as $DBproduct){
                        $product = new \stdClass;
                        $DBproduct->gallery = TraitProduct::gallery(['sku' => $DBproduct->sku]);
                        if(count($DBproduct->gallery)) $DBproduct->image = $DBproduct->gallery[0];
                        $product = $DBproduct;

                        if( count((array)$product) ){
                            $products[] = $product;
                            $product = null;
                        }
                    }
                }

                // Provider's Products
                $PRProducts = Cart_item_provider::select(
                            'carts_items_providers.product_legado_id AS id',
                            'carts_items_providers.provider_id',
                            'carts_items_providers.quantity',
                            'carts_items_providers.sku',
                            'carts_items_providers.name',
                            'carts_items_providers.price',
                            'carts_items_providers.image',
                            DB::raw("CONCAT('/p/',carts_items_providers.name) AS link")
                        )
                        ->where('carts_items_providers.cart_id', $cart->cart_id)
                        ->where('carts_items_providers.active', 1)
                        ->where('carts_items_providers.quantity', '>', 0)
                        ->get();

                if(count($PRProducts)){
                    foreach($PRProducts as $PRProduct){
                        $product = new \stdClass;

                        $product->id = $PRProduct->id;
                        $product->quantity = $PRProduct->quantity;
                        $product->sku = $PRProduct->sku;
                        $product->name = $PRProduct->name;
                        $product->price = $PRProduct->price;
                        $product->image = $PRProduct->image;
                        $product->link = $PRProduct->link;

                        if( count((array)$product) ){
                            $products[] = $product;
                            $product = null;
                        }
                    }
                }

            }
        }

        // dd($products);
        return $products;

    }

    public function checkoutControl(Request $request){

        dd($request->all());
        $process = [
            'step' => 0,
            'data' => [],
        ];
        if( isset($request->key) ){

            $cart = DB::table('Cart AS c')
                    ->select('c.*', 'i.*', 'adb.*', 'ads.*') 
                    ->leftJoin('users AS u', 'c.user_id', '=', 'u.user_id')
                    ->leftJoin('informations AS i', 'i.user_id', '=', 'u.user_id')
                    ->leftJoin('addresses AS adb', 'c.bill_address_id', '=', 'adb.address_id')
                    ->leftJoin('addresses AS ads', 'c.ship_address_id', '=', 'ads.address_id')
                    ->where('c.bridge', $request->key)->first();

            dd($cart);
            if( !empty($cart) ){
                
                if(!empty($cart->confirm)){
                    $process['step'] = 1; // Confirmed
                    if( date('Y-m-d H:i:s', strtotime($cart->confirm."+ 12 hours")) <= date('Y-m-d H:i:s') ) $process['step'] = 0; // Confirmed Expired
                }

                $user = auth()->user();
                
                if(!empty($user)){

                    if(isset($cart->user_id) && $cart->user_id === $user->user_id){
                        $process['step'] = 2;
                        if( isset($cart->bill_address_id) ){
                            $process['step'] = 3;

                            $bill = Address::where("address_id",$cart->bill_address_id)->first();
                            
                            if( !empty($bill) ){
                                $process['data'][$process['step']] = [
                                    'address_id' => $bill['address_id'],
                                    'firstname' => $bill['firstname'],
                                    'lastname' => $bill['lastname'],
                                    'document_id' => $bill['document_id'],
                                ];
                            }

                            if( isset($cart->ship_address_id) ) $process['step'] = 4;
                        }
                    }

                }

            }

        }

        return $process;

    }

    // Control Steps Checkout
    public function checkoutFlow(Request $request){

        $process = [
            'step' => 0, // Step Checkout
            'data' => null // Data Steps Checkout
        ];

        if( isset($request->key) ){ // Exists Key Shopping Cart

            $cart = Cart::where('bridge', $request->key)
                        ->with('billing')
                        ->with('shipping')
                        ->first();

            // dd($cart->billing);

            if( !empty($cart) ){ // Exists Cart From Database
                
                if(!empty($cart->confirm)){
                    
                    if( date('Y-m-d H:i:s', strtotime($cart->confirm."+ 2 hours")) >= date('Y-m-d H:i:s') ) $process['step'] = 1; // Confirmed Not Expired (OK)

                }

                $user = auth()->user();

                if( !empty($user) && $process['step'] === 1 ){ // Exists Session User

                    if( isset($cart->user_id) ){ // Exists User From Cart

                        // $process['data'][1] = $user; // Data User
                        $process['step'] = 2; // Checkout - Step 2 (You can go to the Billing address)

                        if( $cart->user_id !== $user->user_id ){ // The different user as before
                            
                            // Set Null Address Billing / Address Shipping
                            $cart->ship_address_id = null;
                            $cart->bill_address_id = null;
                            $cart->save();

                        }

                        // dd("bill_address_id: ".$cart->ship_address_id.", active: ".$cart->shipping->address_id);

                        if( isset($cart->ship_address_id) && isset($cart->shipping->address_id) ){

                            if( $cart->shipping->active === 1 ){

                                $process['data'][2] = $cart->shipping; // Data Shipping
                                $process['step'] = 3; // Checkout - Step 3 (You can go to the Billing address)

                                if( isset($cart->bill_address_id) && isset($cart->billing->address_id) ){

                                    if( $cart->billing->active === 1 ){
                                        $process['data'][3] = $cart->billing; // Data Billing
                                        $process['step'] = 4; // Checkout - Step 4 (You can go to the Finish Order)
                                    }

                                }

                            }
                            
                        }

                        
                    }

                    // $data = $this->checkoutData($step, $cart, $user);

                }

            }

        }

        return $process;

    }

    private function checkoutData($step, $cart, $user){

        switch($step){
            case 2:
                
                if( !empty($user->information) && $user->information->exists()){
                    
                    $user->information->email = $user->email;
                    // $data_form_bill->firstname = $information->firstname;
                    // $data_form_bill->lastname = $information->lastname;
                    // $data_form_bill->document_id = $information->document_id;
                    // $data_form_bill->numberdocument = $information->numberdocument;
                    // $data_form_bill->continent_id = null;
                    // $data_form_bill->country_id = $information->country_id;;
                    // $data_form_bill->department_id = null;
                    // $data_form_bill->city_id = $information->city_id;
                    // $data_form_bill->location_id = null;

                    if( is_numeric($user->information->city_id) ){

                        $cities = Places::cities([ 'city_id' => $user->information->city_id, 'active' => 1 ]);

                        if(!empty($cities) && count($cities)){
                            foreach($cities as $city){
                                if( is_numeric($city->department_id) )
                                    $user->information->department_id = $city->department_id;
                            }
                        }

                    }

                    $addresses = Information_address::where('information_id',$user->information->information_id)->with('addresses')->get();

                    // if(count($addresses))
                        $user->information->addresses = $addresses;

                }

                return $user->information;
            break;

            case 3:

                // Usuario logueado y carrito ya con datos de facturación

                // Obtener datos de la direcciond e facturación
                $address = $addresses = null;
                
                // Address Shipping Info
                if( !empty($cart->bill_address_id) ){
                    $address = Address::where( 'address_id', $cart->bill_address_id )->first();

                    // Others Addresses Shipping User
                    if( !empty($user->information) && $user->information->exists() ){
                        $addresses = Information_address::where('information_id',$user->information->information_id)
                                        ->with('addresses')->get();
                    }
                }

                

                return [ 'bill' => $address, 'bills' => $addresses ];

            break;

            default:
                return;
        }

    }

}
