<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use App\Models\Product;
use App\Models\Category;
use App\Models\Measure;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categorias
        $category_id = Category::where("name","Infantil")->first()->category_id;
        $measure_id = Measure::where("name","Centimetro")->first()->measure_id;

        // Cactus bailarín recargable con música
        Product::create(
            [
                "name" => "Cactus bailarín recargable con música", 
                "sku" => '10000713',
                "upc" => '10000713',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "¡EL CACTUS BAILARÍN DEL QUE HABLA TODO EL MUNDO! -
                \n¡EL CACTUS MÁS FAMOSO DE TIKTOK! - ¡IMITA LA VOZ!
                \nRECARGABLE
                \nEs un juguete diseñado especialmente para desarrollar las habilidades motrices y de comunicación de los niños, por que sabemos que estos aprenden imitando; ahora se podrán entretener, reír, bailar, aprender a hablar y pasar un buen momento familiar en la compañía del CACTUS DANCING.
                \nLO MEJOR DE TENER EL CACTUS BAILARÍN
                \n\nFácil de usar.
                \nVersión exclusiva que imita cualquier sonido.
                \nContiene canciones diferentes
                \nRespetuoso con el medio ambiente, de material no tóxico y resistente al desgaste.
                \nEl accesorio perfecto para decoración del hogar.
                \nSonidos de calidad
                \n\nNuestro encantador juguete de peluche de cactus, será el regalo perfecto para dar alegría a las personas. 
                \nEl peluche bailará en una forma divertida y cantará canciones alegres, creando un animado ambiente cálido en tu hogar.
                \n\nEL REGALO PERFECTO
                \nEs un regalo original para bebés, niños y niñas, hombre o mujer, madres, padres, hermanos, hermanas, novia, novio, parejas, amigos y amigas.
                \nPara el día de su cumpleaños, navidad, día de san Valentín, aniversarios, día de la madre, fiestas o cualquier ocasión o evento especial.",
                "units" => 1,
                'width' => 12,
                'height' => 32,
                'long' => 12,
                'weight' => 1,
                'price' => 36800,
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Tableta de Dibujo con Luz LED Magic Pad 3 Marcadores
        Product::create(
            [
                "name" => "Tableta de Dibujo con Luz LED Magic Pad 3 Marcadores", 
                "sku" => '1630445161850',
                "upc" => '1630445161850',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "Descubre el fascinante mundo de la creatividad con nuestra Tableta de Dibujo con Luz LED Magic Pad, un dispositivo innovador que combina tecnología avanzada con la magia del arte. Este conjunto incluye además tres marcadores, llevando la experiencia de dibujo a un nivel superior.
                \nTableta De Dibujo Con Luz Led Magic Pad 3 Marcadores Gratis
                \nEl juego incluye 3 marcadores laterales dobles, borrador en seco, tarjeta de refuerzo brillante, guía divertida 30 plantillas.
                \nPulsa el botón para hacer que tu arte brille súper brillante.
                \nPantalla única y transparente para rastrear tus diseños favoritos.
                \nReutilizable: solo tienes que limpiarlo y hacerlo de nuevo.
                \n\nIncluye: 8 efectos de luz diferentes y coloridos, 3 marcadores de doble cara, 30 plantillas para localizar, jugar y aprender.
                \nVIDEO: https://drive.google.com/file/d/1OLs68OqESJSB8I_dqjSz80HXhIkwdUZd/view?usp=sharing",
                "units" => 1,
                'width' => 19,
                'height' => 25,
                'long' => 2,
                'weight' => 1,
                'price' => 24500,
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        $category_id = Category::where("name","Muebles")->first()->category_id;
        $measure_id = Measure::where("name","Kilogramo")->first()->measure_id;
        // Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit
        Product::create(
            [
                "name" => "Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit", 
                "sku" => '10002362',
                "upc" => '10002362',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "Tanto si trabajas en tu negocio, en oficina o de Homeoffice, esta Silla de oficina Ergonómica de Stay Elit será perfecta para ti.
                \nCon su asiento en material de espuma tendrás toda la comodidad para esas largas jornadas de trabajo.
                \nTu espalda te agradecerá gracias a su diseño de respaldo ergonómico y malla transpirable para mantenerte fresco hasta en los días más calurosos. Ajusta tu silla a una altura cómoda para ti gracias a su ascensor de gas de clase 2.
                \nCARACTERÍSTICAS TÉCNICAS
                \n**Hermoso diseño: **Contemporáneo.
                \n**Alta calidad: **Gracias a sus materiales tiene una gran resistencia.
                \n**Versatilidad: **Ideal no solo para el hogar, también para la oficina o negocio.
                \nVer medidas en la imagen, soporta hasta 130Kg
                \nMATERIALES: 
                · Espuma.
                · Tela de malla.
                · Acero.
                · Plástico.
                \nLista para ensamblar, facil armado",
                "units" => 1,
                'width' => 70,
                'height' => 100,
                'long' => 70,
                'weight' => 130,
                'price' => 161100,
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit
        Product::create(
            [
                "name" => "Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit", 
                "sku" => '10002362',
                "upc" => '10002362',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "Tanto si trabajas en tu negocio, en oficina o de Homeoffice, esta Silla de oficina Ergonómica de Stay Elit será perfecta para ti.
                \nCon su asiento en material de espuma tendrás toda la comodidad para esas largas jornadas de trabajo.
                \nTu espalda te agradecerá gracias a su diseño de respaldo ergonómico y malla transpirable para mantenerte fresco hasta en los días más calurosos. Ajusta tu silla a una altura cómoda para ti gracias a su ascensor de gas de clase 2.
                \nCARACTERÍSTICAS TÉCNICAS
                \n**Hermoso diseño: **Contemporáneo.
                \n**Alta calidad: **Gracias a sus materiales tiene una gran resistencia.
                \n**Versatilidad: **Ideal no solo para el hogar, también para la oficina o negocio.
                \nVer medidas en la imagen, soporta hasta 130Kg
                \nMATERIALES: 
                · Espuma.
                · Tela de malla.
                · Acero.
                · Plástico.
                \nLista para ensamblar, facil armado",
                "units" => 1,
                'width' => 70,
                'height' => 100,
                'long' => 70,
                'weight' => 130,
                'price' => 161100,
                'images' => '1',
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Mesa para TV Tunez, Blanco y Café Claro, para televisor de hasta 70 pulgadas
        Product::create(
            [
                "name" => "Mesa para TV Tunez, Blanco y Café Claro, para televisor de hasta 70 pulgadas", 
                "sku" => '10000263',
                "upc" => '10000263',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "**Mesa para Televisor de hasta ** 70.
                \nElaborado en Madera aglomerada MDP, recubierta con láminas melamínicas de excelente calidad, en color Blanco y Café Claro.
                \nTransforma tu espacio de entretenimiento con esta imponente Mesa para Televisor diseñada para ofrecer un equilibrio perfecto entre estilo y funcionalidad. Elaborada en madera aglomerada MDP y recubierta con láminas melamínicas de excelente calidad, esta mesa destaca por su elegante combinación de colores Blanco y Café Claro.
                \nImportante: Este producto no incluye elementos decorativos ni ambientación.
                \n* Información Importante: * Este producto llega desarmado, Incluye instructivo de fácil armado con todas las instrucciones, el cliente debe armarlo siguiendo el manual paso a paso (No incluye destornilladores ni herramientas caseras básicas necesarias para armar. *Por favor tenga cuidado al armar y no fuerce las piezas.*Las imágenes son ambientadas, su compra no incluye: accesorios, electrodomésticos, objetos decorativos, aparatos electrónicos, instalación, grifería, ni ningún otro producto. Producto de fabricación nacional, excelente calidad.",
                "units" => 1,
                'width' => 160,
                'height' => 47,
                'long' => 35,
                'weight' => 1300,
                'price' => 240500,
                'images' => '1|2|3|4|5|6|7|8|9',
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Kit x 2 Sillas Acolchadas Tipo Bar - Gris
        Product::create(
            [
                "name" => "Sillas Acolchadas Tipo Bar", 
                "sku" => '10000233',
                "upc" => '10000233',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "Silla Acolchada Tipo Bar. 
                \nSilla Tapizada en Eco cuero de mayor resistencia que el cuero ecológico y que recubre una espuma de alta densidad haciendo su asiento y espaldar cómodo y confortable. 
                \nCon base cromada Hidráulica para graduar su altura a tu necesidad. 
                \nCaucho macizo antideslizante en la parte inferior de la base para evitar rayar los pisos.
                \n\nIMPORTANTE
                \nHidráulico trae un tapón que se debe retirar al momento de ensamblar (retirar y Botar)
                \nRecomendaciones de limpieza
                \nLimpiar la silla regularmente con un trapo húmedo para mantenerla libre de polvo o mugre en general, no usar esponjillas, detergentes, solventes, hipoclorito o sustancias que puedan deteriorar la silla.
                \nNo se siente en los brazos o el espaldar de la silla.
                \nUso interior, no exterior.
                \nRecuerda que por ser una pieza de ensamble se debe de hacer un ajuste periódicamente.
                \n\n*EL DESPACHO SE REALIZARÁ EN 5 DÍAS HÁBILES A PARTIR DEL MOMENTO DE LA COMPRA*",
                "units" => 2,
                'width' => 41,
                'height' => 113,
                'long' => 35,
                'weight' => 13,
                'price' => 397000,
                'images' => '1|2|3|4|5|6|7',
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Silla Plegable Playa Camping Incluye Funda Y Portavaso Rojo
        Product::create(
            [
                "name" => "Silla Plegable Playa Camping Incluye Funda Y Portavaso Rojo", 
                "sku" => '10002363',
                "upc" => '10002363',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "GARDECOR BY STAY ELIT SILLA PLEGABLE DE CAMPISMO 
                \n¡Complementa tus viajes en todo momento con la nueva silla plegable para camping, playa o paseos de Stay Elit! La silla cuenta con un hueco para vaso en uno de los reposabrazos. ¡Ideal para llevarla a donde sea! Al ser una silla plegable es fácil de transportar ocupando el menor espacio posible, además incluye una bolsa con asa para guardarla. ¡Calidad garantizada! Sus materiales son altamente resistentes, su estructura es de acero y tela tipo poliéster. 
                \nBENEFICIOS · Cómoda gracias a su diseño ergonómico. · Ideal para actividades en el exterior y el hogar. 
                \nCONTENIDO 1 Silla plegable de campismo. 
                \nCARACTERÍSTICAS TÉCNICAS Hermoso diseño: \nContemporáneo. Alta calidad: Gracias a sus materiales tiene una gran resistencia. \nVersatilidad: Ideal no solo para actividades en el exterior, si no también para el hogar.",
                "units" => 1,
                'width' => 50,
                'height' => 80,
                'long' => 50,
                'weight' => 1.8,
                'price' => 65600,
                'images' => '1|2|3|4|5|6',
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );

        // Escritorio Mesa de Computador Bertolini Color Blanco
        Product::create(
            [
                "name" => "Escritorio Mesa de Computador Bertolini", 
                "sku" => '10000189',
                "upc" => '10000189',
                "type" => 0, // 0 => Producto, 1, => Servicio
                "measure_id" => $measure_id,
                "category_id" => $category_id,
                "description" => "Escritorio Pixel Bertolini 3360 - Color Blanco",
                "units" => 1,
                'width' => 50,
                'height' => 80,
                'long' => 50,
                'weight' => 1.8,
                'price' => 166100,
                'images' => '1|2|3|4',
                'tax' => 1, // 0 = Sin impuesto, 1 = Con impuesto
            ]
        );
    }
}
