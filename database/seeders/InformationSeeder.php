<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\City;
use App\Models\Country;
use App\Models\Document;
use App\Models\Information;
use App\Models\Currency;
use App\Models\Language;

class InformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country_id = Country::select('country_id')->where('name','Colombia')->first()->country_id;
        $currency_id = Currency::select('currency_id')->where('name','Pesos Colombianos')->first()->currency_id;
        $city_id = City::select('city_id')
            ->where('name','Bogotá')
            ->where('country_id',$country_id)
            ->first()->city_id;
        
        $document_id = Document::select('document_id')->where('code','CC')->first()->document_id;
        $language_id = Language::select('language_id')->where('prefix','es')->first()->language_id;

        $user_id = User::select('user_id')->where('email','client2024@web.co')->first()->user_id;
        Information::create([ 
            "user_id" => $user_id, "firstname" => "Client", "lastname" => "Test", 
            "document_id" => $document_id, "numberdocument" => "1010101010", "photo" => "default.png", "phone" => "1111111", 
            "mobile" => "1111111111", "birthdate" => "2024-05-20 16:30:00", "gender" => "I", 
            "language_id" => $language_id, "city_id" => $city_id, "country_id" => $country_id, "currency_id" => $currency_id
        ]);

        $user_id = User::select('user_id')->where('email','admin2024@ecommerce.co')->first()->user_id;
        Information::create([ 
            "user_id" => $user_id, "firstname" => "Administrator", "lastname" => "Store", 
            "document_id" => $document_id, "numberdocument" => "1111111111", "photo" => "default.png", "phone" => "1111111", 
            "mobile" => "2222222222", "birthdate" => "2024-05-20 16:35:00", "gender" => "I", 
            "language_id" => $language_id, "city_id" => $city_id, "country_id" => $country_id, "currency_id" => $currency_id
        ]);

        $user_id = User::select('user_id')->where('email','system2024@ecommerce.co')->first()->user_id;
        Information::create([ 
            "user_id" => $user_id, "firstname" => "Dev", "lastname" => "System", 
            "document_id" => $document_id, "numberdocument" => "1313131313", "photo" => "default.png", "phone" => "3333333", 
            "mobile" => "3333333333", "birthdate" => "2024-05-20 16:40:00", "gender" => "I", 
            "language_id" => $language_id, "city_id" => $city_id, "country_id" => $country_id, "currency_id" => $currency_id
        ]);

        unset(
            $user_id,
            $document_id,
            $city_id
        );
    }
}
