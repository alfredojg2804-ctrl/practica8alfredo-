<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * php artisan db:seed --class=ProductSeeder
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Reloj Elegance Pro',
                'description' => 'Un reloj sofisticado con correa de cuero y acabados en acero inoxidable. Perfecto para cualquier ocasión formal.',
                'price' => 1250.00,
                'image' => null,
            ],
            [
                'name' => 'Audífonos SoundMax',
                'description' => 'Cancelación de ruido activa y sonido de alta fidelidad. Disfruta de hasta 40 horas de música continua.',
                'price' => 2499.50,
                'image' => null,
            ],
            [
                'name' => 'Smartphone Ultra Z',
                'description' => 'Cámara de 108MP, pantalla AMOLED de 120Hz y el procesador más rápido del mercado.',
                'price' => 15999.00,
                'image' => null,
            ],
            [
                'name' => 'Laptop Air Slim',
                'description' => 'Potencia y portabilidad extremas. 16GB RAM, 512GB SSD y solo 1.2kg de peso.',
                'price' => 22500.00,
                'image' => null,
            ],
            [
                'name' => 'Cámara Reflex Pro',
                'description' => 'Captura cada detalle con su sensor full-frame y grabación en 4K. Incluye lente 18-55mm.',
                'price' => 18700.00,
                'image' => null,
            ],
            [
                'name' => 'Mochila Tech Guard',
                'description' => 'Impermeable y con compartimentos acolchados para proteger todos tus dispositivos electrónicos.',
                'price' => 850.00,
                'image' => null,
            ],
            [
                'name' => 'Teclado Mecánico RGB',
                'description' => 'Interruptores táctiles y retroiluminación personalizable. Ideal para gaming y productividad.',
                'price' => 1100.00,
                'image' => null,
            ],
            [
                'name' => 'Monitor 4K Curved',
                'description' => 'Inmersión total con su panel curvo de 32 pulgadas y colores ultra realistas.',
                'price' => 7800.00,
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
