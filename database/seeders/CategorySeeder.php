<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Categorías iniciales (que ya tenías)
            'Audífonos y Audio',
            'Cámaras y Fotografía',
            'Drones y Accesorios',
            'Smartwatches y Wearables',
            'Gadgets y Electrónica',
            'Computadores y Accesorios',
            'Hogar Inteligente',
            'Gaming',
            'Accesorios para Celulares',
            'Iluminación LED',

            // ✅ Nuevas categorías (más de 25)
            'Seguridad y Videovigilancia',
            'Herramientas Eléctricas',
            'Organización del Hogar',
            'Salud y Cuidado Personal',
            'Fitness y Deportes',
            'Mascotas y Accesorios',
            'Automotriz y Accesorios para Carros',
            'Accesorios para Moto',
            'Juguetes y Hobbies',
            'Coleccionables y Anime',
            'Moda Masculina',
            'Moda Femenina',
            'Ropa Deportiva',
            'Maletas y Viajes',
            'Oficina y Papelería',
            'Decoración',
            'Accesorios para Computadores',
            'Cables y Adaptadores',
            'Almacenamiento (USB / SSD / SD)',
            'Audio Profesional (Micrófonos / Mezcladores)',
            'Videojuegos (Consolas / Accesorios)',
            'Domótica / IoT',
            'Electrónica Vehicular',
            'Energía (Powerbanks / Paneles Solares)',
            'Hogar y Cocina',
            'Belleza y Maquillaje',
            'Termos y Botellas premium',
            'Mochilas antirrobo',
            'Ferretería',
            'Herramientas de precisión',
            'Accesorios para streaming',
            'Parlantes Bluetooth',
            'Realidad Virtual y Aumentada',
            'Repuestos para Electrónica',
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'is_active' => true
            ]);
        }
    }
}
