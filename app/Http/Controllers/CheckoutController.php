<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;


use App\Models\User;
use App\Models\Token;
use App\Models\Information;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Document;
use App\Models\Country;
use App\Models\Nomenclature;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart_item;

use Validator;

use App\Traits\Places;

use App\Traits\Product as TraitProduct;


class CheckoutController extends Controller
{

    use Places, TraitProduct;

    protected $template = 'templates.ecommerce';

    public function billing_nouse(Request $request){

        $response = [];
        if( !isset($request->key) ){

            $validator = Validator::make($request->all(),[
                // 'name' => 'required string max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed', // required_with:password_confirmation|same:password_confirmation
                'password_confirmation' => 'required'
            ]);

            if( $validator->fails() ){
                // dd($validator->errors()->messages());
                $errors = '';
                foreach($validator->errors()->messages() as $error){
                    if( is_array($error) ) $errors .= "\n".implode("| ", $error);
                    else $errors .= "\n{$error}";
                    // dd($errors);
                }
                return response()->json(['status' => 0, 'result' => $errors])->getContent();
            }

            $cart = Cart::where('bridge', $request->key)->first();

            if(!empty($cart)){

                // Crear la información (Si no tiene) y dirección de facturación 

                // Actualizar el carrito con el ID de la direccion de facturación 
                
            }


        }

        return parent::apiResponse($response);

    }

    // View Checkout
    public function getUserAddresses(): Array
    {

        $userAddresses = [];
        
        if( auth()->user() ){

            $user = User::where('user_id',auth()->user()->user_id)->with('information')->first();

            if( !empty($user) ){

                $addresses = Address::where('information_id',$user->information->information_id)->get();
                
                // dd($addresses);

                if( !empty($addresses) ){
                    foreach( $addresses as $address ){

                        if( intval($address->active) && !in_array($address->address_id, array_column($userAddresses, 'address_id'))){

                            if( !empty($address->location_id) )
                                $places = Places::placeParent('location', $address->location_id); // If have location, have city, department/state and country
                            else if( !empty($address->city_id) )
                                $places = Places::placeParent('city', $address->city_id); // If have city, have department/state and country
                            
                            if( !isset($address->parts) )
                                $parts = explode(" ", $address->address);
                            
                            else{

                                if( is_numeric(strpos($address->address, '|')) )
                                    $parts = explode(" ", str_replace("|", " ", $address->address));

                            }

                            if( !isset($parts[0]) ) $parts[0] = '';
                            if( !isset($parts[1]) ) $parts[1] = '';
                            if( !isset($parts[2]) ) $parts[2] = '';
                            if( !isset($parts[3]) ) $parts[3] = '';
                            if( !isset($parts[4]) ) $parts[4] = '';
                            if( !isset($parts[5]) ) $parts[5] = '';

                            $address->parts = $parts;

                            array_push($userAddresses, [
                                'address_id' => $address->address_id,
                                // 'firstname' => $address->firstname,
                                // 'lastname' => $address->lastname,
                                // 'document_id' => $address->document_id,
                                // 'numberdocument' => $address->numberdocument,
                                'name' => $address->name.( (strlen($address->description) && trim($address->description) != trim($address->name)) ? ' '.$address->description : '' ),
                                'address' => $address->address,
                                // 'nomenclature_1' => $address->parts[0],
                                // 'number_1' => $address->parts[1],
                                // 'number_2' => $address->parts[2],
                                // 'nomenclature_2' => $address->parts[3],
                                // 'number_3' => $address->parts[4],
                                // 'nomenclature_3' => $address->parts[5],
                                // 'country_id' => ( (isset($places->country)) ? $places->country['id'] : 0 ),
                                // 'department_id' => ( (isset($places->department)) ? $places->department['id'] : 0 ),
                                // 'city_id' => ( (isset($places->city)) ? $places->city['id'] : 0 ),
                                // 'location_id' => ( (isset($places->location)) ? $places->location['id'] : 0 ),
                                // 'phone' => $address->phone,
                                // 'mobile' => $address->mobile,
                                'is_billing' => $address->is_billing,
                                'is_shipping' => $address->is_shipping,
                            ]);
                        }
                    } // End foreach addresses
                }
            }
        
        }

        return $userAddresses;
    }


    /**
     * |---------------------------------------
     * |    Steps Checkout
     * |    
     */

    // View Checkout
    public function checkout(Request $request): View
    {

        $addresses = $this->getUserAddresses(); // Addresses from auth user

        $documents = Document::select('document_id AS id', 'code', 'name')->where('active', 1)->orderBy('code')->get();

        $countries = Country::select('country_id AS id', 'name', 'zip', 'indicative')->where('active', 1)->orderBy('name')->get();

        $nomenclatures = Nomenclature::select('nomenclature_id AS id', 'name')->where('active', 1)->orderBy('name')->get();

        // session('cart', '$2y$12$x0aUY387sJB87i30qHsp2eaYdPURwknXxlSF54kWmbLZlTk42Y0Um');
        // session()->put('cart', '$2y$12$x0aUY387sJB87i30qHsp2eaYdPURwknXxlSF54kWmbLZlTk42Y0Um');
        // session(['cart' => '$2y$12$x0aUY387sJB87i30qHsp2eaYdPURwknXxlSF54kWmbLZlTk42Y0Um']);
        $checkout = ( ( $request->session()->has('cart') ) ? $this->getDataCheckout( $request->session()->get('cart') ) : null );

        // dd( $checkout );

        return view("{$this->template}.checkout", compact('documents','countries', 'nomenclatures', 'addresses', 'checkout'));

    }

    public function getDataCheckout( $key ){

        try{

            // dd(session()->all()); // ->get('clave')
            
            $data = new \stdClass;

            $data->exists = false;

            if( strlen($key) ){

                $user = auth()->user();

                if( !empty($user) ){

                    // dd($user->information);
                    if(!$user->information->exists()) $user->information = null;
                    $cart = Cart::where('bridge', $key)->where('user_id',$user->user_id)
                        ->with('billing')
                        ->with('shipping')
                        ->with('paymentMethod')
                        ->with('user')
                        ->first();

                }else
                    $cart = Cart::where('bridge', $key)->first();
                
                if( !empty($cart) ){

                    $data->exists = true;
                    $data->id = $cart->cart_id?? 0;
                    $data->cart = $cart;
                    $data->user = $cart->user?? null;

                    $data->billing = ( (!empty($cart->billing)) ? $cart->billing->with('city')->first() : null );
                    $data->shipping = ( (!empty($cart->shipping)) ? $cart->shipping->with('city')->first() : null );
                    
                    $data->paymentMethod = $cart->paymentMethod?? null;

                }

            }
            
            // dd($data->billing->city->name);

            return $data;

        }catch(Exception $ex){
            
        }

    }

    /**
     * |--------------------------------------------------------------------------
     * |    Step 1/5 - (Confirmation)
     * |
     */

    public function confirm(Request $request){

        $response = ['status' => 0, 'result' => "Not found Cart"];
        if( isset($request->key) ){

            $cart = Cart::where('bridge', $request->key)->first();

            if(!empty($cart)){

                $request->session()->put('cart', $cart->bridge);
                $cart->confirm = date('Y-m-d H:i:s');
                $cart->save();
                $response = ['status' => 1, 'result' => true];
                
            }

        }

        return response()->json($response)->getContent();

    }

    /**
     * |--------------------------------------------------------------------------
     * |    Step 2/5 - (Login / Register)
     * |
     */

    public function logger(Request $request){
        dd($request->all());
    } 

    /**
     * |--------------------------------------------------------------------------
     * |    Step 3/5 - (Shipping)
     * |
     */

    public function useAddress(Request $request)
    {

        // dd($request->all());
        $address = null;

        $cart = $this->validCart($request->key);

        
        if( $cart->exists && $request->id > 0 ){

            $address = Address::find($request->id);

            if( !empty($address) ){

                // dd($address);

                if( intval($address->active) ){

                    if( in_array($request->type, [ 'ship', 'bill' ]) ){
                        $address->is_shipping = $address->is_billing = 1;
                        $address->save();
                    }

                    if( !empty($address->location_id) )
                        $places = Places::placeParent('location', $address->location_id); // If have location, have city, department/state and country
                    else if( !empty($address->city_id) )
                        $places = Places::placeParent('city', $address->city_id); // If have city, have department/state and country
                    
                    // dd($places);

                    $address->country_id = ( (isset($places->country)) ? $places->country['id'] : 0 );
                    $address->department_id = ( (isset($places->department)) ? $places->department['id'] : 0 );
                    $address->city_id = ( (isset($places->city)) ? $places->city['id'] : 0 );
                    $address->location_id = ( (isset($places->location)) ? $places->location['id'] : 0 );

                    $parts = explode("|",$address->parts);

                    if( !isset($parts[0]) ) $parts[0] = '';
                    if( !isset($parts[1]) ) $parts[1] = '';
                    if( !isset($parts[2]) ) $parts[2] = '#';
                    if( !isset($parts[3]) ) $parts[3] = '';
                    if( !isset($parts[4]) ) $parts[4] = '';
                    if( !isset($parts[5]) ) $parts[5] = '-';
                    if( !isset($parts[6]) ) $parts[6] = '';
                    if( !isset($parts[7]) ) $parts[7] = '';

                    $address->parts = explode("|",$address->parts);                    

                }

            }
        
        }

        return $address;

    }

    public function shipping(Request $request){
        
        // dd($request->all());

        // "key" => ""
        // "address_id" => ""
        // "firstname" => "Julian"
        // "lastname" => "Rodriguez"
        // "document_id" => "1"
        // "document" => "1024537577"
        // "country_id" => "26"
        // "department_id" => "14"
        // "city_id" => "1"
        // "location_id" => "1"
        // "address" => "CRA 53a#125-13"
        // "parts" => Array Ex. [ 'CRA', '53a', '#', '13A', 'Oeste', '-', '125', 'Sur' ]
        // "description" => null
        // "phone" => "2322157"
        // "mobile" => "3028626889"

        $cart = $this->validCart($request->key);
        // dd($cart->user);

        $execute = [ "status" => false , "response" => null ];

        if($cart->exists){

            $address_id = ( ( isset($request->address_id) && $request->address_id?? 0 > 0 ) ? intval($request->address_id) : 0 );

            // Si seleccionó una direccion existente como información de facturación
            if( $address_id ){

                // Buscar la direccion de facturación
                $address = Address::select('address_id', 'is_shipping')->where('address_id',$address_id)->first();

            }else{

                // Obtener el ID de la información del usuario 
                // $information = Information::where('user_id', $cart->user->user_id)->first();
                // dd($cart->user->information->information_id);
                // Crear la direccion de facturación
                $address = Address::create([
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'document_id' => $request->document_id,
                    'information_id' => $cart->user->information->information_id,
                    'numberdocument' => $request->document,
                    'name' => $request->description,
                    'address' => $request->address,
                    'parts' => implode("|",$request->parts),
                    'description' => $request->description,
                    'city_id' => $request->city_id,
                    'location_id' => $request->location_id,
                    'phone' => $request->phone,
                    'mobile' => $request->mobile?? null,
                    'is_billing' => 0,
                    'is_shipping' => 1,
                    'active' => 1
                ]);

            }

            if( !empty($address) ){
                // Actualizar direccion para facturación
                $address->is_shipping = 1;
                $address->save();
                // Actualizar carrito con la direccion de facturación
                $objCart = Cart::where('cart_id',$cart->id)->first();
                $objCart->ship_address_id = $address->address_id;
                $objCart->save();
                $execute['status'] = true;
            }

        }

        return parent::apiResponse($execute);

    }

    /**
     * |--------------------------------------------------------------------------
     * |    Step 4/5 - (Billing)
     * |
     */

    public function billing(Request $request){

        // dd($request->all());

        // "key" => ""
        // "address_id" => ""
        // "firstname" => "Julian"
        // "lastname" => "Rodriguez"
        // "document_id" => "1"
        // "document" => "1024537577"
        // "country_id" => "26"
        // "department_id" => "14"
        // "city_id" => "1"
        // "location_id" => "1"
        // "address" => "CRA 53a#125-13"
        // "parts" => Array Ex. [ 'CRA', '53a', '#', '13A', 'Oeste', '-', '125', 'Sur' ]
        // "description" => null
        // "phone" => "2322157"
        // "mobile" => "3028626889"

        $cart = $this->validCart($request->key);
        // dd($cart->user);

        $execute = [ "status" => false , "response" => null ];

        if($cart->exists){

            $address_id = ( ( isset($request->address_id) && $request->address_id?? 0 > 0 ) ? intval($request->address_id) : 0 );

            // Si seleccionó una direccion existente como información de facturación
            if( $address_id ){

                // Buscar la direccion de facturación
                $address = Address::select('address_id', 'is_billing')->where('address_id',$address_id)->first();

            }else{

                // Crear la direccion de facturación
                $address = Address::create([
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'information_id' => $cart->user->information->information_id,
                    'document_id' => $request->document_id,
                    'numberdocument' => $request->document,
                    'name' => $request->description,
                    'address' => $request->address,
                    'parts' => implode("|",$request->parts),
                    'description' => $request->description,
                    'city_id' => $request->city_id,
                    'location_id' => $request->location_id,
                    'phone' => $request->phone,
                    'mobile' => $request->mobile?? null,
                    'is_billing' => 1,
                    'is_shipping' => 0,
                    'active' => 1
                ]);

            }

            if( !empty($address) ){
                // Actualizar direccion para facturación
                $address->is_billing = 1;
                $address->save();
                // Actualizar carrito con la direccion de facturación
                $objCart = Cart::where('cart_id',$cart->id)->first();
                $objCart->bill_address_id = $address->address_id;
                $objCart->save();
                $execute['status'] = true;
            }

        }

        return parent::apiResponse($execute);

    }

    /**
     * |--------------------------------------------------------------------------
     * |    Step 5/5 - (Payment - Finished)
     * |
     */

    public function payment(Request $request){
        dd($request->all());
    } 





    /**
     * |--------------------------------------------------------------------------
     * |    Others Functions
     * |
     */

    private function validCart(String $key)
    {
        $data = new \stdClass;
        if( strlen($key) ){

            $user = auth()->user();

            if( !empty($user) ){

                // dd($user->information);
                $user->information = ( ($user->information->exists()) ? $user->information : null);
                $cart = Cart::where('bridge', $key)->where('user_id',$user->user_id)->first();

            }else
                $cart = Cart::where('bridge', $key)->first();

        }
        $data->exists = (!empty($cart));
        $data->data = ( (!empty($cart)) ? $cart : null );
        $data->id = ( (!empty($cart)) ? $cart->cart_id : 0 );
        $data->user = $user?? null;

        return $data;
    }


}
