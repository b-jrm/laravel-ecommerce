<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Continent;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // America del sur
        $america = Continent::where('name','América del sur')->first();

        // PENDIENTE DEFINIR CODIGOS DE PAISES ISO ALPHA2 / ALPHA3, PARA RELACIONAR EL TIPO DE MONEDA (class Exchangerate) CON EL PAIS (class Geolocation) 

        Country::create([ "name" => "Argentina", "iso_alpha2" => "AR", "iso_alpha3" => "ARG", "phone_code" => "+54", "capital" => "Buenos Aires", "currency" => "Peso argentino", "currency_code" => "ARS", "official_language" => "Español", "population" => 45800000, "timezone" => "UTC-3", "internet_domain" => ".ar", "demonym" => "argentino/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Bolivia", "iso_alpha2" => "BO", "iso_alpha3" => "BOL", "phone_code" => "+591", "capital" => "Sucre / La Paz", "currency" => "Boliviano", "currency_code" => "BOB", "official_language" => "Español, Quechua, Aymara", "population" => 12200000, "timezone" => "UTC-4", "internet_domain" => ".bo", "demonym" => "boliviano/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Brasil", "iso_alpha2" => "BR", "iso_alpha3" => "BRA", "phone_code" => "+55", "capital" => "Brasilia", "currency" => "Real brasileño", "currency_code" => "BRL", "official_language" => "Portugués", "population" => 203000000, "timezone" => "UTC-3", "internet_domain" => ".br", "demonym" => "brasileño/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Chile", "iso_alpha2" => "CL", "iso_alpha3" => "CHL", "phone_code" => "+56", "capital" => "Santiago", "currency" => "Peso chileno", "currency_code" => "CLP", "official_language" => "Español", "population" => 19600000, "timezone" => "UTC-3/UTC-4", "internet_domain" => ".cl", "demonym" => "chileno/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Colombia", "iso_alpha2" => "CO", "iso_alpha3" => "COL", "phone_code" => "+57", "capital" => "Bogotá", "currency" => "Peso colombiano", "currency_code" => "COP", "official_language" => "Español", "population" => 52000000, "timezone" => "UTC-5", "internet_domain" => ".co", "demonym" => "colombiano/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Ecuador", "iso_alpha2" => "EC", "iso_alpha3" => "ECU", "phone_code" => "+593", "capital" => "Quito", "currency" => "Dólar estadounidense", "currency_code" => "USD", "official_language" => "Español", "population" => 18000000, "timezone" => "UTC-5", "internet_domain" => ".ec", "demonym" => "ecuatoriano/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Guyana", "iso_alpha2" => "GY", "iso_alpha3" => "GUY", "phone_code" => "+592", "capital" => "Georgetown", "currency" => "Dólar guyanés", "currency_code" => "GYD", "official_language" => "Inglés", "population" => 800000, "timezone" => "UTC-4", "internet_domain" => ".gy", "demonym" => "guyanés/guyanesa", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Paraguay", "iso_alpha2" => "PY", "iso_alpha3" => "PRY", "phone_code" => "+595", "capital" => "Asunción", "currency" => "Guaraní", "currency_code" => "PYG", "official_language" => "Español, Guaraní", "population" => 7400000, "timezone" => "UTC-4", "internet_domain" => ".py", "demonym" => "paraguayo/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Perú", "iso_alpha2" => "PE", "iso_alpha3" => "PER", "phone_code" => "+51", "capital" => "Lima", "currency" => "Sol", "currency_code" => "PEN", "official_language" => "Español", "population" => 34000000, "timezone" => "UTC-5", "internet_domain" => ".pe", "demonym" => "peruano/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Surinam", "iso_alpha2" => "SR", "iso_alpha3" => "SUR", "phone_code" => "+597", "capital" => "Paramaribo", "currency" => "Dólar surinamés", "currency_code" => "SRD", "official_language" => "Neerlandés", "population" => 600000, "timezone" => "UTC-3", "internet_domain" => ".sr", "demonym" => "surinamés/surinamesa", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Uruguay", "iso_alpha2" => "UY", "iso_alpha3" => "URY", "phone_code" => "+598", "capital" => "Montevideo", "currency" => "Peso uruguayo", "currency_code" => "UYU", "official_language" => "Español", "population" => 3500000, "timezone" => "UTC-3", "internet_domain" => ".uy", "demonym" => "uruguayo/a", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Venezuela", "iso_alpha2" => "VE", "iso_alpha3" => "VEN", "phone_code" => "+58", "capital" => "Caracas", "currency" => "Bolívar", "currency_code" => "VES", "official_language" => "Español", "population" => 28000000, "timezone" => "UTC-4", "internet_domain" => ".ve", "demonym" => "venezolano/a", "continent_id" => $america->continent_id ]);

        Country::create([ "name" => "Antigua y Barbuda", "code_iso_2" => "AG", "code_iso_3" => "AG", "indicative" => "+1-268", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Aruba", "code" => "AG", "indicative" => "+1-268", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Bahamas", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Barbados", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Cuba", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Dominica", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Grenada", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Guadalupe", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Haití", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Islas Caimán", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Islas Turcas y Caicos", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Islas Vírgenes", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Jamaica", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Martinica", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Puerto Rico", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "República Dominicana", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "San Bartolomé", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "San Cristóbal y Nieves", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "San Vicente y las Granadinas", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Santa Lucía", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Trinidad y Tobago", "continent_id" => $america->continent_id ]);
        
        Country::create([ "name" => "Argentina", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Bolivia", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Brasil", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Chile", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Colombia", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Ecuador", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Guyana", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Guyana Francesa", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Paraguay", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Perú", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Suriname", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Uruguay", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Venezuela", "continent_id" => $america->continent_id ]);

        // America central
        $america = Continent::where('name','América central')->first();

        Country::create([ "name" => "Belice", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Costa Rica", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "El Salvador", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Guatemala", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Honduras", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Nicaragua", "continent_id" => $america->continent_id ]);
        Country::create([ "name" => "Panamá", "continent_id" => $america->continent_id ]);

        // America del norte
        $america = Continent::where('name','América del norte')->first();

        Country::create([ "name" => "México", "continent_id" => $america->continent_id ]);
        unset($america);

        // Europa
        $europa = Continent::where('name','Europa')->first();

        // Paises (Europa)
        Country::create([ "name" => "Rusia", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Alemania", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Reino Unido", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Francia", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Italia", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "España", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Ucrania", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Polonia", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Rumania", "continent_id" => $europa->continent_id ]);
        Country::create([ "name" => "Países Bajos", "continent_id" => $europa->continent_id ]);
 
    }
}
