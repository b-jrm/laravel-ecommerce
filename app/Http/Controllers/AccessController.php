<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Validator;

use App\Models\User;
use App\Models\Token;
use App\Models\Information;
use App\Models\Cart;

class AccessController extends Controller
{

    /**
     * |    
     * |    Define If Exists Email @var Bool
     * |__________________________________
     */
    public function checkEmail(Request $request) // : Bool
    {
        $exists = 1;
        if( isset($request->email) && strlen($request->email) ){
            $email = User::where('email', $request->email)->first();
            $exists = (!empty($email) ? 1 : 0);
        }
        return $exists;
    }

    public function register(Request $request){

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

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        
        if( empty($user) )
            return response()->json([ 'status' => 0, 'result' => 'Failed register' ])->getContent();

        $token = $user->createToken('auth_token')->plainTextToken;

        if( empty($token) )
            return response()->json([ 'status' => 0, 'result' => 'Failed create token' ], 401 )->getContent();

        Token::create([ 
            'user_id' => $user->user_id,
            'token' => $token,
            'expires_at' => date('Y-m-d H:i:s', strtotime("+ 1 days"))
        ]);

        // Information::create([ 'user_id' => $user->user_id ]);

        // From register checkout store
        if( isset($request->key) && $request->checkout )
        {
            $cart = Cart::where('bridge', $request->key)->first();
            if(!empty($cart)){
                if( $cart->user_id != $user->user_id ){
                    // Si es un usuario diferente ya no se tiene en cuenta las direcciones de facturacion ni de envio,
                    // Debe ingresarlas nuevamente, por ser un usuario nuevo (Set Null Addresses)
                    $cart->bill_address_id = null;
                    $cart->ship_address_id = null;
                }
                $cart->user_id = $user->user_id;
                $cart->save();
                Auth::login($user);
            }
        }

        return response()->json([ 
            'status' => 1,
            'result' => 'Welcome, '.$user->email.'!', 
            'access' => [ 
                'type' => 'Bearer', 
                'token' => $token 
            ],
            'user' => [
                'email' => $user->email,
                'name' => $request->name?? null,
                'verified_at' => $user->email_verified_at
            ]
        ]);

    }

    public function login(Request $request){
           
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        
        $remember = ($request->has('remember') ? true : false);
        
        if(!Auth::attempt($credentials, $remember))
            return response()->json([ 'status' => 0, 'result' => 'Unauthorized Credentials User' ], 401 )->getContent();
        
        
        $user = User::select(
                    'users.user_id',
                    'users.email',
                    'users.email_verified_at',
                    DB::raw("CONCAT(informations.firstname,' ',informations.lastname) AS nickname")
                )
                ->leftJoin('informations','users.user_id','informations.user_id')
                ->where('users.email',$request->email)
                    ->first();

        if(empty($user))
            return response()->json([ 'status' => 0, 'result' => 'Unknown Credentials User' ], 401 )->getContent();
            
        $last_token = Token::where('user_id',$user->user_id)
                            ->where('expires_at','>',date('Y-m-d H:i:s'))
                            ->first();

        if( !empty($last_token) ){
            $token = $last_token->token;
            $last_token->expires_at = date('Y-m-d H:i:s', strtotime("+ 1 days"));
            $last_token->save();
        }else{
            $token = $user->createToken('auth_token')->plainTextToken;
            Token::create([ 
                'user_id' => $user->user_id,
                'token' => $token,
                'expires_at' => date('Y-m-d H:i:s', strtotime("+ 1 days"))
            ]);
        }

        // From login checkout store
        if( isset($request->key) && $request->checkout )
        {
            $cart = Cart::where('bridge', $request->key)->first();
            if(!empty($cart)){
                $cart->user_id = $user->user_id;
                $cart->save();
            }
        }

        if(!empty($user) && !empty($token)) Auth::login($user);

        return response()->json([ 
            'status' => 1,
            'result' => 'Authorized, '.$user->email.'!', 
            'user' => [
                'email' => $user->email,
                'name' => ((strlen($user->nickname)) ? $user->nickname : ''),
                'verified_at' => $user->email_verified_at,
            ],
            'access' => [ 
                'type' => 'Bearer', 
                'token' => $token 
            ]
        ]);

    }
    
    public function logout() {
        
        Auth::logout();
  
        return Redirect('/');

    }

    public function confirmation(Request $request){

        $user = User::where('user_id',$request->user_id)->where('email_verified_at',null)->first();

        if( empty($user) )
            return response()->json([ 'status' => 0, 'result' => 'Unknown or expired link' ], 401 )->getContent();

        $user->email_verified_at = date('Y-m-d H:i:s');
        $user->save();

        return response()->json([ 
            'status' => 1,
            'result' => 'Confirmed, '.mb_strtolower($user->email).'!', 
        ]);

    }
    
    public function auth(Request $request){

        $authorized = [ 
            'status' => 0,
            'result' => 'Unknown or Expired Token'
        ];

        if( $request->bearerToken() ){
            $token = Token::select(
                    'users.email',
                    'users.email_verified_at',
                    'informations.photo',
                    'informations.firstname',
                    'informations.lastname',
                    'informations.photo',
                    'tokens.expires_at'
                )
                ->join('users', 'tokens.user_id', 'users.user_id')
                ->join('informations', 'users.user_id', 'informations.user_id')
                ->where('tokens.token',$request->bearerToken())
                ->first();

            if(!empty($token) && date('Y-m-d H:i:s') <= date('Y-m-d H:i:s', strtotime($token['expires_at']))){
                $authorized['status'] = 1;
                $authorized['result'] = 'The token is valid';
                $authorized['user'] = [
                    'email' => $token['email'],
                    'firstname' => $token['firstname'],
                    'lastname' => $token['lastname'],
                    'photo' => $token['photo'],
                    'verified_at' => $token['email_verified_at']
                ];
            }
        }

        return response()->json($authorized);

    }
    
}
