<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Measure;

class MeasureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Measure::create(['symbol' => 't', 'name' => 'Tonelada']);
        Measure::create(['symbol' => 'g', 'name' => 'Gramo']);
        Measure::create(['symbol' => 'mg', 'name' => 'Miligramo']);
        Measure::create(['symbol' => 'µg', 'name' => 'Microgramo']);
        Measure::create(['symbol' => 'kg', 'name' => 'Kilogramo']);
        Measure::create(['symbol' => 'k', 'name' => 'Kilo']);
        Measure::create(['symbol' => 'l', 'name' => 'Litro']);
        Measure::create(['symbol' => 'mm', 'name' => 'Milimetro']);
        Measure::create(['symbol' => 'cm', 'name' => 'Centimetro']);
        Measure::create(['symbol' => 'p', 'name' => 'Pulgada']);
        Measure::create(['symbol' => 'm', 'name' => 'Metro']);
        Measure::create(['symbol' => 'km', 'name' => 'Kilometro']);
        Measure::create(['symbol' => 'km', 'name' => 'Kilometro']);
    }
}
