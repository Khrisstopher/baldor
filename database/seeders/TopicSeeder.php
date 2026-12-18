<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            'Suma Algebraica' => 'Aprende a sumar expresiones algebraicas, identificar términos semejantes y reducir expresiones con variables y coeficientes.',

            'Resta Algebraica' => 'Practica la sustracción de expresiones algebraicas, aplicando correctamente las reglas de los signos y la reducción de términos semejantes.',

            'Multiplicación Algebraica' => 'Estudia la multiplicación de expresiones algebraicas mediante las propiedades de los exponentes y la propiedad distributiva.',

            'División Algebraica' => 'Aprende a dividir expresiones algebraicas, simplificar cocientes y aplicar las leyes de los exponentes.',

            'Productos Notables' => 'Reconoce y desarrolla identidades algebraicas frecuentes, como el cuadrado de un binomio y el producto de binomios conjugados.',

            'Factorización' => 'Aprende a descomponer expresiones algebraicas en productos de factores mediante diferentes técnicas de factorización.',
        ];

        foreach ($topics as $title => $description) {
            Topic::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'description' => $description,
                    'position' => array_search($title, array_keys($topics)) + 1,
                ]
            );
        }
    }
}
