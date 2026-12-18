<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            'suma-algebraica' => [
                [
                    'statement' => 'Simplifica la expresión: $3x+2x$',
                    'options' => ['$4x$', '$5x$', '$6x$', '$7x$'],
                    'answer' => '$5x$',
                    'explanation' => 'Los dos términos son semejantes porque tienen la misma variable y el mismo exponente. Sumamos sus coeficientes: $3+2=5$. Conservamos la variable $x$. Por tanto, el resultado es $5x$.',
                ],
                [
                    'statement' => 'Reduce la siguiente expresión: $(4a-3b)+(2a+5b)$',
                    'options' => ['$6a+2b$', '$6a-8b$', '$2a+2b$', '$8a+2b$'],
                    'answer' => '$6a+2b$',
                    'explanation' => 'Como hay un signo positivo delante del segundo paréntesis, podemos eliminar los paréntesis sin cambiar los signos: $4a-3b+2a+5b$. Agrupamos términos semejantes: $(4a+2a)+(-3b+5b)$. Sumamos los coeficientes: $6a+2b$.',
                ],
                [
                    'statement' => 'Simplifica: $-2x+7x-3x$',
                    'options' => ['$2x$', '$8x$', '$-2x$', '$12x$'],
                    'answer' => '$2x$',
                    'explanation' => 'Todos los términos son semejantes porque contienen la misma variable $x$. Sumamos sus coeficientes, respetando los signos: $-2+7-3=2$. Conservamos la variable. El resultado es $2x$.',
                ],
                [
                    'statement' => 'Efectúa la suma: $(3m^2+2m-1)+(m^2-5m+4)$',
                    'options' => ['$4m^2-3m+3$', '$4m^2+7m+3$', '$3m^2-3m+3$', '$4m^2-3m-5$'],
                    'answer' => '$4m^2-3m+3$',
                    'explanation' => 'Eliminamos los paréntesis porque están separados por un signo positivo. Agrupamos los términos semejantes: $(3m^2+m^2)+(2m-5m)+(-1+4)$. Operamos los coeficientes: $4m^2-3m+3$.',
                ],
                [
                    'statement' => 'Simplifica: $(2x^2-3x+5)+(x^2+4x-2)$',
                    'options' => ['$3x^2+x+3$', '$3x^2-7x+7$', '$2x^2+x+3$', '$3x^2+x+7$'],
                    'answer' => '$3x^2+x+3$',
                    'explanation' => 'Quitamos los paréntesis y agrupamos los términos semejantes: $(2x^2+x^2)+(-3x+4x)+(5-2)$. Sumamos los coeficientes de cada grupo: $3x^2+x+3$.',
                ],
            ],

            'resta-algebraica' => [
                [
                    'statement' => 'Simplifica: $8x-3x$',
                    'options' => ['$5x$', '$11x$', '$-5x$', '$4x$'],
                    'answer' => '$5x$',
                    'explanation' => 'Los términos son semejantes porque tienen la misma variable y el mismo exponente. Restamos sus coeficientes: $8-3=5$. Conservamos la variable $x$. El resultado es $5x$.',
                ],
                [
                    'statement' => 'Efectúa: $(7a+4b)-(3a+2b)$',
                    'options' => ['$4a+2b$', '$4a+6b$', '$10a+2b$', '$4a-2b$'],
                    'answer' => '$4a+2b$',
                    'explanation' => 'El signo negativo delante del segundo paréntesis cambia los signos de todos sus términos: $7a+4b-3a-2b$. Agrupamos términos semejantes: $(7a-3a)+(4b-2b)$. Efectuamos las restas: $4a+2b$.',
                ],
                [
                    'statement' => 'Simplifica: $5x-(2x-4)$',
                    'options' => ['$3x-4$', '$3x+4$', '$7x-4$', '$7x+4$'],
                    'answer' => '$3x+4$',
                    'explanation' => 'El signo negativo delante del paréntesis cambia los signos de sus términos: $5x-2x+4$. Agrupamos los términos semejantes y restamos sus coeficientes: $5x-2x=3x$. El término independiente es $+4$. El resultado es $3x+4$.',
                ],
                [
                    'statement' => 'Realiza la operación: $(6m^2+3m-5)-(2m^2-4m+1)$',
                    'options' => ['$4m^2+7m-6$', '$4m^2-m-4$', '$8m^2+7m-6$', '$4m^2+7m+6$'],
                    'answer' => '$4m^2+7m-6$',
                    'explanation' => 'Cambiamos los signos de todos los términos del segundo paréntesis: $6m^2+3m-5-2m^2+4m-1$. Agrupamos términos semejantes: $(6m^2-2m^2)+(3m+4m)+(-5-1)$. Realizamos las operaciones: $4m^2+7m-6$.',
                ],
                [
                    'statement' => 'Simplifica: $(4x^2-3x+7)-(2x^2+5x-3)$',
                    'options' => ['$2x^2-8x+10$', '$2x^2+2x+4$', '$6x^2-8x+10$', '$2x^2-8x+4$'],
                    'answer' => '$2x^2-8x+10$',
                    'explanation' => 'Eliminamos el segundo paréntesis cambiando todos sus signos: $4x^2-3x+7-2x^2-5x+3$. Agrupamos: $(4x^2-2x^2)+(-3x-5x)+(7+3)$. Operamos cada grupo y obtenemos $2x^2-8x+10$.',
                ],
            ],

            'multiplicacion-algebraica' => [
                [
                    'statement' => 'Multiplica: $(3x)(4x^2)$',
                    'options' => ['$12x^3$', '$7x^3$', '$12x^2$', '$7x^2$'],
                    'answer' => '$12x^3$',
                    'explanation' => 'Multiplicamos los coeficientes: $3\\cdot4=12$. Después multiplicamos las potencias de la misma base sumando sus exponentes: $x\\cdot x^2=x^{1+2}=x^3$. El resultado es $12x^3$.',
                ],
                [
                    'statement' => 'Desarrolla: $-2a(3a-5)$',
                    'options' => ['$-6a^2+10a$', '$-6a^2-10a$', '$6a^2+10a$', '$-5a^2+10a$'],
                    'answer' => '$-6a^2+10a$',
                    'explanation' => 'Aplicamos la propiedad distributiva: multiplicamos $-2a$ por cada término del paréntesis. Primero: $(-2a)(3a)=-6a^2$. Después: $(-2a)(-5)=+10a$. Unimos los resultados: $-6a^2+10a$.',
                ],
                [
                    'statement' => 'Multiplica los binomios: $(x+3)(x+2)$',
                    'options' => ['$x^2+5x+6$', '$x^2+6x+5$', '$x^2+5x-6$', '$x^2+6$'],
                    'answer' => '$x^2+5x+6$',
                    'explanation' => 'Multiplicamos cada término del primer binomio por cada término del segundo: $x\\cdot x+x\\cdot2+3\\cdot x+3\\cdot2$. Obtenemos $x^2+2x+3x+6$. Reducimos los términos semejantes: $x^2+5x+6$.',
                ],
                [
                    'statement' => 'Desarrolla: $(2m-1)(m+4)$',
                    'options' => ['$2m^2+7m-4$', '$2m^2+9m-4$', '$2m^2+7m+4$', '$2m^2-7m-4$'],
                    'answer' => '$2m^2+7m-4$',
                    'explanation' => 'Aplicamos la propiedad distributiva: $(2m)(m)+(2m)(4)+(-1)(m)+(-1)(4)$. Multiplicamos cada término: $2m^2+8m-m-4$. Reducimos los términos semejantes: $8m-m=7m$. El resultado es $2m^2+7m-4$.',
                ],
                [
                    'statement' => 'Multiplica y simplifica: $(3x+2)(x-2)$',
                    'options' => ['$3x^2-4x-4$', '$3x^2+4x-4$', '$3x^2-6x-4$', '$3x^2-4x+4$'],
                    'answer' => '$3x^2-4x-4$',
                    'explanation' => 'Multiplicamos cada término del primer binomio por los del segundo: $(3x)(x)+(3x)(-2)+2(x)+2(-2)$. Obtenemos $3x^2-6x+2x-4$. Reducimos los términos semejantes: $-6x+2x=-4x$. El resultado es $3x^2-4x-4$.',
                ],
            ],

            'division-algebraica' => [
                [
                    'statement' => 'Divide: $\\frac{12x^3}{3x}$',
                    'options' => ['$4x^2$', '$4x^3$', '$9x^2$', '$4x$'],
                    'answer' => '$4x^2$',
                    'explanation' => 'Dividimos los coeficientes: $12\\div3=4$. Después dividimos las potencias de la misma base restando sus exponentes: $x^3\\div x=x^{3-1}=x^2$. El resultado es $4x^2$, con $x\\neq0$.',
                ],
                [
                    'statement' => 'Simplifica: $\\frac{-15a^4b^2}{5a^2b}$',
                    'options' => ['$-3a^2b$', '$-3a^2b^2$', '$3a^2b$', '$-10a^2b$'],
                    'answer' => '$-3a^2b$',
                    'explanation' => 'Dividimos los coeficientes: $-15\\div5=-3$. Para las potencias de $a$, restamos exponentes: $a^{4-2}=a^2$. Para las potencias de $b$: $b^{2-1}=b$. Unimos los resultados: $-3a^2b$, con $a\\neq0$ y $b\\neq0$.',
                ],
                [
                    'statement' => 'Divide el polinomio entre el monomio: $\\frac{8x^2+12x}{4x}$',
                    'options' => ['$2x+3$', '$2x+4$', '$4x+3$', '$2x+3x$'],
                    'answer' => '$2x+3$',
                    'explanation' => 'Dividimos cada término del polinomio entre el monomio $4x$: $\\frac{8x^2}{4x}+\\frac{12x}{4x}$. En la primera división obtenemos $2x$ y en la segunda obtenemos $3$. Sumamos los resultados: $2x+3$, con $x\\neq0$.',
                ],
                [
                    'statement' => 'Simplifica: $\\frac{x^2-9}{x-3}$, con $x\\neq 3$.',
                    'options' => ['$x+3$', '$x-3$', '$x^2+3$', '$x+9$'],
                    'answer' => '$x+3$',
                    'explanation' => 'Reconocemos una diferencia de cuadrados: $x^2-9=(x-3)(x+3)$. Sustituimos en la fracción: $\\frac{(x-3)(x+3)}{x-3}$. Simplificamos el factor común $x-3$ y obtenemos $x+3$. La condición $x\\neq3$ evita que el denominador original sea cero.',
                ],
                [
                    'statement' => 'Divide y simplifica: $\\frac{6m^3-9m^2+3m}{3m}$, con $m\\neq 0$.',
                    'options' => ['$2m^2-3m+1$', '$2m^2+3m+1$', '$2m^2-3m-1$', '$3m^2-3m+1$'],
                    'answer' => '$2m^2-3m+1$',
                    'explanation' => 'Dividimos cada término del numerador entre $3m$: $\\frac{6m^3}{3m}-\\frac{9m^2}{3m}+\\frac{3m}{3m}$. Obtenemos $2m^2-3m+1$. La condición $m\\neq0$ garantiza que el divisor no sea cero.',
                ],
            ],

            'productos-notables' => [
                [
                    'statement' => 'Desarrolla el cuadrado del binomio: $(x+4)^2$',
                    'options' => ['$x^2+8x+16$', '$x^2+4x+16$', '$x^2+8x+8$', '$x^2+16$'],
                    'answer' => '$x^2+8x+16$',
                    'explanation' => 'Aplicamos la fórmula del cuadrado de una suma: $(a+b)^2=a^2+2ab+b^2$. Sustituimos $a=x$ y $b=4$: $x^2+2(x)(4)+4^2$. Simplificamos: $x^2+8x+16$.',
                ],
                [
                    'statement' => 'Desarrolla: $(a-5)^2$',
                    'options' => ['$a^2-10a+25$', '$a^2-5a+25$', '$a^2+10a+25$', '$a^2-25$'],
                    'answer' => '$a^2-10a+25$',
                    'explanation' => 'Aplicamos la fórmula del cuadrado de una diferencia: $(a-b)^2=a^2-2ab+b^2$. Sustituimos $a=a$ y $b=5$: $a^2-2(a)(5)+5^2$. Simplificamos: $a^2-10a+25$.',
                ],
                [
                    'statement' => 'Calcula el producto de binomios conjugados: $(x+3)(x-3)$',
                    'options' => ['$x^2-9$', '$x^2+9$', '$x^2-6x+9$', '$x^2+6x-9$'],
                    'answer' => '$x^2-9$',
                    'explanation' => 'Reconocemos dos binomios conjugados, que tienen los mismos términos pero signos opuestos. Aplicamos la fórmula $(a+b)(a-b)=a^2-b^2$. Sustituimos: $x^2-3^2$. Elevamos al cuadrado: $x^2-9$.',
                ],
                [
                    'statement' => 'Desarrolla: $(2m+1)^2$',
                    'options' => ['$4m^2+4m+1$', '$4m^2+2m+1$', '$2m^2+4m+1$', '$4m^2+1$'],
                    'answer' => '$4m^2+4m+1$',
                    'explanation' => 'Aplicamos la fórmula del cuadrado de una suma: $(a+b)^2=a^2+2ab+b^2$. Sustituimos $a=2m$ y $b=1$: $(2m)^2+2(2m)(1)+1^2$. Calculamos cada término: $4m^2+4m+1$.',
                ],
                [
                    'statement' => 'Multiplica los binomios conjugados: $(3x-2)(3x+2)$',
                    'options' => ['$9x^2-4$', '$9x^2+4$', '$9x^2-12x+4$', '$6x^2-4$'],
                    'answer' => '$9x^2-4$',
                    'explanation' => 'Identificamos dos binomios conjugados y aplicamos la fórmula $(a-b)(a+b)=a^2-b^2$. Sustituimos $a=3x$ y $b=2$: $(3x)^2-2^2$. Elevamos cada término al cuadrado: $9x^2-4$.',
                ],
            ],

            'factorizacion' => [
                [
                    'statement' => 'Factoriza la expresión: $6x+12$',
                    'options' => ['$6(x+2)$', '$6(x+12)$', '$3(x+2)$', '$2(3x+12)$'],
                    'answer' => '$6(x+2)$',
                    'explanation' => 'Buscamos el máximo factor común de los términos $6x$ y $12$. Ambos son divisibles entre $6$. Extraemos ese factor: $6x+12=6(x+2)$. Comprobamos aplicando la propiedad distributiva: $6(x+2)=6x+12$.',
                ],
                [
                    'statement' => 'Factoriza la diferencia de cuadrados: $x^2-25$',
                    'options' => ['$(x-5)(x+5)$', '$(x-5)^2$', '$(x+5)^2$', '$(x-25)(x+1)$'],
                    'answer' => '$(x-5)(x+5)$',
                    'explanation' => 'Identificamos una diferencia de cuadrados: $x^2-25=x^2-5^2$. Aplicamos la fórmula $a^2-b^2=(a-b)(a+b)$. Sustituimos: $(x-5)(x+5)$.',
                ],
                [
                    'statement' => 'Factoriza el trinomio: $x^2+7x+12$',
                    'options' => ['$(x+3)(x+4)$', '$(x+2)(x+6)$', '$(x-3)(x-4)$', '$(x+1)(x+12)$'],
                    'answer' => '$(x+3)(x+4)$',
                    'explanation' => 'Buscamos dos números cuyo producto sea $12$ y cuya suma sea $7$. Esos números son $3$ y $4$, porque $3\\cdot4=12$ y $3+4=7$. Por tanto, factorizamos el trinomio como $(x+3)(x+4)$.',
                ],
                [
                    'statement' => 'Factoriza el trinomio cuadrado perfecto: $x^2-10x+25$',
                    'options' => ['$(x-5)^2$', '$(x+5)^2$', '$(x-10)(x+5)$', '$(x-5)(x+5)$'],
                    'answer' => '$(x-5)^2$',
                    'explanation' => 'Reconocemos un trinomio cuadrado perfecto: $x^2-10x+25$. El primer término es $x^2$, el último es $5^2$ y el término central es $-2(x)(5)=-10x$. Por tanto, escribimos el trinomio como $(x-5)^2$.',
                ],
                [
                    'statement' => 'Extrae el factor común: $3a^2+6a$',
                    'options' => ['$3a(a+2)$', '$3a(a+6)$', '$a(3a+6)$', '$6a(a+2)$'],
                    'answer' => '$3a(a+2)$',
                    'explanation' => 'Buscamos el factor común de ambos términos. El máximo factor común de $3a^2$ y $6a$ es $3a$. Dividimos cada término entre ese factor: $3a^2\\div3a=a$ y $6a\\div3a=2$. Colocamos los resultados dentro del paréntesis: $3a(a+2)$.',
                ],
            ],
        ];

        foreach ($topics as $slug => $exercises) {
            $topic = Topic::where('slug', $slug)->firstOrFail();

            foreach ($exercises as $index => $exercise) {
                Exercise::updateOrCreate(
                    [
                        'topic_id' => $topic->id,
                        'position' => $index + 1,
                    ],
                    $exercise
                );
            }
        }
    }
}
