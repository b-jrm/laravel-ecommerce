<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Country;
use App\Models\Nomenclature;

class NomenclatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $colombia = Country::where('name','Colombia')->first();

        if(!empty($colombia)){

            // Nomenclaturas de colombia
            Nomenclature::create([ "abbrv" => "AC", "name" => "Avenida calle", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AD", "name" => "Administración", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ADL", "name" => "Adelante", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AER", "name" => "Aeropuerto", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AG", "name" => "Agencia", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AGP", "name" => "Agrupación", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AK", "name" => "Avenida carrera", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AL", "name" => "Altillo", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ALD", "name" => "Al lado", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ALM", "name" => "Almacén", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AP", "name" => "Apartamento", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "APTDO", "name" => "Apartado", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ATR", "name" => "Atrás", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AUT", "name" => "Autopista", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AV", "name" => "Avenida", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "AVIAL", "name" => "Anillo vial", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "BG", "name" => "Bodega", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "BL", "name" => "Bloque", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "BLV", "name" => "Boulevard", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "BRR", "name" => "Barrio", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "C", "name" => "Corregimiento", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CA", "name" => "Casa", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CAS", "name" => "Caserío", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CC", "name" => "Centro comercial", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CD", "name" => "Ciudadela", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CEL", "name" => "Célula", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CEN", "name" => "Centro", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CIR", "name" => "Circular", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CL", "name" => "Calle", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CLJ", "name" => "Callejón", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CN", "name" => "Camino", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CON", "name" => "Conjunto residencial", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CONJ", "name" => "Conjunto", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CR", "name" => "Carrera", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CRT", "name" => "Carretera", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CRV", "name" => "Circunvalar", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "CS", "name" => "Consultorio", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "DG", "name" => "Diagonal", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "DP", "name" => "Depósito", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "DPTO", "name" => "Departamento", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "DS", "name" => "Depósito sótano", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ED", "name" => "Edificio", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "EN", "name" => "Entrada", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ES", "name" => "Escalera", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ESQ", "name" => "Esquina", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ESTE", "name" => "Este", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ET", "name" => "Etapa", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "EX", "name" => "Exterior", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "FCA", "name" => "Finca", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "GJ", "name" => "Garaje", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "GS", "name" => "Garaje sótano", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "GT", "name" => "Glorieta", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "HC", "name" => "Hacienda", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "HG", "name" => "Hangar", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "IN", "name" => "Interior", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "IP", "name" => "Inspección de Policía", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "IPD", "name" => "Inspección Departamental", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "IPM", "name" => "Inspección Municipal", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "KM", "name" => "Kilómetro", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "LC", "name" => "Local", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "LM", "name" => "Local mezzanine", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "LT", "name" => "Lote", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "MD", "name" => "Módulo", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "MJ", "name" => "Mojón", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "MLL", "name" => "Muelle", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "MN", "name" => "Mezzanine", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "MZ", "name" => "Manzana", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "NOMBRE VIA", "name" => "Vías de nombre común", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "NORTE", "name" => "Norte", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "O", "name" => "Oriente", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "OCC", "name" => "Occidente", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "OESTE", "name" => "Oeste", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "OF", "name" => "Oficina", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "P", "name" => "Piso", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PA", "name" => "Parcela", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PAR", "name" => "Parque", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PD", "name" => "Predio", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PH", "name" => "Penthouse", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PJ", "name" => "Pasaje", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PL", "name" => "Planta", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PN", "name" => "Puente", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "POR", "name" => "Portería", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "POS", "name" => "Poste", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PQ", "name" => "Parqueadero", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PRJ", "name" => "Paraje", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PS", "name" => "Paseo", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PT", "name" => "Puesto", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "PW", "name" => "Park Way", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "RP", "name" => "Round Point", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SA", "name" => "Salón", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SC", "name" => "Salón comunal", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SD", "name" => "Salida", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SEC", "name" => "Sector", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SL", "name" => "Solar", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SM", "name" => "Súper manzana", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SS", "name" => "Semisótano", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ST", "name" => "Sótano", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SUITE", "name" => "Suite", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "SUR", "name" => "Sur", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "TER", "name" => "Terminal", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "TERPLN", "name" => "Terraplén", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "TO", "name" => "Torre", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "TV", "name" => "Transversal", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "TZ", "name" => "Terraza", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "UN", "name" => "Unidad", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "UR", "name" => "Unidad residencial", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "URB", "name" => "Urbanización", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "VRD", "name" => "Vereda", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "VTE", "name" => "Variante", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ZF", "name" => "Zona franca", "country_id" => $colombia->country_id ]);
            Nomenclature::create([ "abbrv" => "ZN", "name" => "Zona", "country_id" => $colombia->country_id ]);
            
        }

    }
}
