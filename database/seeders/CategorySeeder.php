<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categorias
        Category::create(["name" => "Tecnologia"]);
        Category::create(["name" => "Supermercado"]);
        Category::create(["name" => "Ropa y moda"]);
        Category::create(["name" => "Vehiculos"]);
        Category::create(["name" => "Bebé"]);
        Category::create(["name" => "Infantil"]);
        Category::create(["name" => "Hogar"]);
        Category::create(["name" => "Cocina"]);
        Category::create(["name" => "Muebles"]);
        Category::create(["name" => "Ferreteria"]);
        Category::create(["name" => "Deportes"]);
        Category::create(["name" => "Relojes y Accesorios"]);
        Category::create(["name" => "Salud y bienestar"]);
        Category::create(["name" => "Adultos"]);
        Category::create(["name" => "Papeleria y Oficina"]);
        Category::create(["name" => "Mascotas"]);
        Category::create(["name" => "Farmacia"]);
        Category::create(["name" => "Halloween"]);
        Category::create(["name" => "Navidad"]);

        // Subcategorias
        $hogar = Category::where("name","Hogar")->first();
        Category::create(["name" => "Muebles y Decoración", "belongs_to" => $hogar->category_id]);

        $market = Category::where("name","Supermercado")->first();
        Category::create(["name" => "Alimentos y Bebidas", "belongs_to" => $market->category_id]);
        Category::create(["name" => "Aseo", "belongs_to" => $market->category_id]);
        

    }
}
