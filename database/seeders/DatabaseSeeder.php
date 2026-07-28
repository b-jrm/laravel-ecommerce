<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->truncateTable([
            'users',
            'profiles',
            'users_profiles',
            'documents',
            'continents',
            'countries',
            'departments',
            'cities',
            'locations',
            'documents_countries',
            'languages',
            'currencies',
            'informations',
            'measures',
            'categories',
            'products',
            'nomenclatures',
        ]);

        $this->call([
            UserSeeder::class,
            ProfileSeeder::class,
            DocumentSeeder::class,
            ContinentSeeder::class,
            CountrySeeder::class,
            DepartmentSeeder::class,
            CitySeeder::class,
            LocationSeeder::class,
            LanguageSeeder::class,
            CurrencySeeder::class,
            InformationSeeder::class,
            MeasureSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            NomenclatureSeeder::class,
        ]);
    }

    function truncateTable(array $tables){

        // Desactiva la revisión de llaves foraneas
    	DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

    	foreach ($tables as $table) {
    		// Vaciar la tabla de los registros que tenga
    		DB::table($table)->truncate();
            // Schema::dropIfExists($table);
    	}

    	// Activa la revisión de llaves foraneas
    	DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

    }
}
