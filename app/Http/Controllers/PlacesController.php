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
use App\Models\City;

use App\Traits\Places;

class PlacesController extends Controller
{
    use Places;

    public function department(Request $request){

        $deparments = Places::departments(['country_id' => $request->country_id, 'active' => 1]);
        return parent::apiResponse($deparments);

    }

    public function city(Request $request){

        $cities = Places::cities(['department_id' => $request->department_id, 'active' => 1]);

        return parent::apiResponse($cities);

    }

    public function location(Request $request){

        $locations = Places::locations(['city_id' => $request->city_id, 'active' => 1]);

        return parent::apiResponse($locations);

    }

    // Pendiente definir como obtener todos los departamentos/estados a partir del ID DE LA CIUDAD, ademas si hay departamentos, obtener el pais al que pertenece el departamento/estado
    public function parentCity(Int $city){

        $cities = City::select(
                    'departments.department_id', 
                    'cities.department_id')
                ->join('departments', 'cities.department_id', 'department.department_id')
                ->where(['city_id' => $city, 'active' => 1]);

        return parent::apiResponse($cities);

    }

}
