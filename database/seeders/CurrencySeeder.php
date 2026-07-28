<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Currency::create(['prefix' => 'COP', 'name' => 'Pesos Colombianos', 'description' => 'Moneda Colombiana']);
        Currency::create(['prefix' => 'USD', 'name' => 'Dolar americano', 'description' => 'Moneda de Estados unidos']);
    }
}
