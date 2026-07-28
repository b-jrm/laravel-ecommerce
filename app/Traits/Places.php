<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Models\Continent;
use App\Models\Country;
use App\Models\Department;
use App\Models\City;
use App\Models\Location;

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

trait Places
{
    public static function continents(Array $filter = []){

        // $continents = new \stdClass;

        return Continent::select(
                        'continent_id AS id',
                        'name'
                    )
                    ->when(count($filter), function ($query) use ($filter) {
                        foreach($filter as $column => $value){

                            if(Schema::hasColumn('continents', $column))
                                $query->where($column,$value);

                        }
                    })->orderBy('name')->get();

    }

    public static function countries(Array $filter = []){

        return Country::select(
                        'country_id AS id',
                        'name'
                    )
                    ->when(count($filter), function ($query) use ($filter) {
                        foreach($filter as $column => $value){

                            if(Schema::hasColumn('countries', $column))
                                $query->where($column,$value);

                        }
                    })->orderBy('name')->get();

    }

    public static function departments( Array $filter = [] ) : Array {

        $records = Department::when(count($filter), function ($query) use ($filter) {
                        foreach($filter as $column => $value){

                            if(Schema::hasColumn('departments', $column))
                                $query->where($column,$value);

                        }
                    })->orderBy('name')->get();

        $departments = [];

        if( !empty($records) ){
            
            foreach($records as $record){
                $departments [] = [
                    'id' => $record->department_id,
                    'name' => $record->name,
                    'zip' => $record->zip,
                    'indicative' => $record->indicative,
                ];
            }

        }

        return $departments;

    }

    public static function cities( Array $filter = [] ) : Array {

        $records = City::when(count($filter), function ($query) use ($filter) {
                        foreach($filter as $column => $value){

                            if(Schema::hasColumn('cities', $column))
                                $query->where($column,$value);

                        }
                    })->orderBy('name')->get();

        $cities = [];

        if( count($records) ){
            
            foreach($records as $record){
                
                $cities [] = [
                    'id' => $record->city_id,
                    'name' => $record->name,
                    'zip' => $record->zip,
                    'indicative' => $record->indicative,
                ];

            }

        }

        return $cities;

    }

    public static function locations(Array $filter = []){

        $records = Location::when(count($filter), function ($query) use ($filter) {
                        foreach($filter as $column => $value){

                            if(Schema::hasColumn('locations', $column))
                                $query->where($column,$value);

                        }
                    })->orderBy('name')->get();

        $locations = [];

        if( count($records) ){
            
            foreach($records as $record){
                
                $locations [] = [
                    'id' => $record->location_id,
                    'name' => $record->name,
                    'zip' => $record->zip
                ];

            }

        }

        return $locations;

    }

    // Obtener ubicaciones de donde pertenece un lugar
    public static function placeParent( String $of, Int $id ){

        $places = new \stdClass;

        // Location
        if( $of === 'location' ){

            $location = Location::where('location_id', $id)->with('city')->first();

            if( !empty($location) ){

                $places->location = [
                    'id' => $location->location_id,
                    'name' => $location->name,
                    'zip' => $location->zip
                ];

                if( !empty($location->city) && $location->city->active ){

                    $places->city = [
                        'id' => $location->city->city_id,
                        'name' => $location->city->name,
                        'zip' => $location->city->zip,
                        'indicative' => $location->city->indicative
                    ];

                    $of = 'department';
                    $id = $location->city->department_id;

                }

            }

        }

        // City
        if( $of === 'city' ){

            $city = City::where('city_id', $id)->with('department')->with('country')->first();
            // dd($city);
            if( !empty($city) ){

                $places->city = [
                    'id' => $city->city_id,
                    'name' => $city->name,
                    'zip' => $city->zip,
                    'indicative' => $city->indicative
                ];

                if( !empty($city->department) && $city->department->active ){

                    $places->department = [
                        'id' => $city->department->department_id,
                        'name' => $city->department->name,
                        'zip' => $city->department->zip,
                        'indicative' => $city->department->indicative
                    ];
                    
                    $of = 'country';
                    $id = $city->department->country_id;

                    if( !empty($city->country) && $city->country->active ){

                        $places->country = [
                            'id' => $city->country->country_id,
                            'name' => $city->country->name,
                            'zip' => $city->country->zip,
                            'indicative' => $city->country->indicative
                        ];

                        $of = 'continent';
                        $id = $city->country->continent_id;
                        
                    }

                }
                
            }

        }

        // Department
        if( $of === 'department' ){

            $department = Department::where('department_id', $id)->with('country')->first();

            if( !empty($department) ){

                $places->department = [
                    'id' => $department->department_id,
                    'name' => $department->name,
                    'zip' => $department->zip,
                    'indicative' => $department->indicative
                ];

                if( !empty($department->country) && $department->country->active ){

                    $places->country = [
                        'id' => $department->country->country_id,
                        'name' => $department->country->name,
                        'zip' => $department->country->zip,
                        'indicative' => $department->country->indicative
                    ];

                    $of = 'continent';
                    $id = $department->country->continent_id;
                    
                }
                
            }

        }

        // Country
        if( $of === 'country' ){

            $country = Country::where('country_id', $id)->with('continent')->first();

            if( !empty($country) ){

                $places->country = [
                    'id' => $country->country_id,
                    'name' => $country->name,
                    'zip' => $country->zip,
                    'indicative' => $country->indicative
                ];

                if( !empty($country->continent) ){

                    $places->continent = [
                        'id' => $country->continent->continent_id,
                        'name' => $country->continent->name
                    ];
                    
                }
                
            }

        }

        // Continent
        if( $of === 'continent' ){

            $continent = Continent::where('continent_id', $id)->first();

            if( !empty($continent) ){

                $places->continent = [
                    'id' => $continent->continent_id,
                    'name' => $continent->name
                ];
                
            }

        }

        return $places;

    }

}
