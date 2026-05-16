<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CelularSeeder extends Seeder
{
    public function run(): void
    {
        \DB::table('celulares')->insert([
            [
                'nombre' => 'iPhone 15 Pro',
                'marca' => 'Apple',
                'descripcion' => 'Chip A17 Pro, cuerpo de titanio y cámara de 48MP.',
                'precio' => 1450000.00,
                'stock' => 10,
                'imagen' => 'iphone15pro.jpg',
            ],
            [
                'nombre' => 'iPhone 14',
                'marca' => 'Apple',
                'descripcion' => 'Pantalla Super Retina XDR y sistema de cámara dual.',
                'precio' => 1050000.00,
                'stock' => 15,
                'imagen' => 'iphone14.jpg',
            ],
            [
                'nombre' => 'iPhone 13',
                'marca' => 'Apple',
                'descripcion' => 'Chip A15 Bionic y gran autonomía de batería.',
                'precio' => 950000.00,
                'stock' => 20,
                'imagen' => 'iphone13.jpg',
            ],
            [
                'nombre' => 'Samsung S24 Ultra',
                'marca' => 'Samsung',
                'descripcion' => 'Pantalla de 6.8 pulgadas con IA integrada y S-Pen.',
                'precio' => 2200000.00,
                'stock' => 5,
                'imagen' => 'samsung24ultra.jpg',
            ],
            [
                'nombre' => 'Samsung Galaxy A54',
                'marca' => 'Samsung',
                'descripcion' => 'Equilibrio perfecto entre precio y rendimiento 5G.',
                'precio' => 650000.00,
                'stock' => 25,
                'imagen' => 'samsunggalaxya54.jpg',
            ],
            [
                'nombre' => 'Samsung Galaxy Z Fold 5',
                'marca' => 'Samsung',
                'descripcion' => 'El smartphone plegable más potente del mercado.',
                'precio' => 8500000.00,
                'stock' => 3,
                'imagen' => 'samsunggalaxyzfold5.jpg',
            ],
            [
                'nombre' => 'Xiaomi 13 Pro',
                'marca' => 'Xiaomi',
                'descripcion' => 'Lente Leica y carga ultra rápida de 120W.',
                'precio' => 650000.00,
                'stock' => 15,
                'imagen' => 'xiaomi13pro.jpg',
            ],
            [
                'nombre' => 'Redmi Note 12 Pro',
                'marca' => 'Xiaomi',
                'descripcion' => 'Cámara de 108MP y pantalla AMOLED a 120Hz.',
                'precio' => 780000.00,
                'stock' => 30,
                'imagen' => 'redminote12pro.jpg',
            ],
            [
                'nombre' => 'Xiaomi Poco F5',
                'marca' => 'Xiaomi',
                'descripcion' => 'El rey de la potencia bruta para gaming.',
                'precio' => 1100000.00,
                'stock' => 12,
                'imagen' => 'xiaomipocof5.jpg',
            ],
        ]);
    }
}
