<?php

namespace App\Mocks;

class ProductMock
{
    public static function all()
    {
        return [
            [
                'id' => 1,
                'nombre' => 'Laptop Razer Blade',
                'precio' => 2499,
                'categoria' => 'Hardware',
                'stock' => 5
            ],
            [
                'id' => 2,
                'nombre' => 'Teclado Mecánico RGB',
                'precio' => 120,
                'categoria' => 'Periféricos',
                'stock' => 15
            ],
            [
                'id' => 3,
                'nombre' => 'Monitor curvo 34"',
                'precio' => 450,
                'categoria' => 'Monitores',
                'stock' => 8
            ]
        ];
    }
}
