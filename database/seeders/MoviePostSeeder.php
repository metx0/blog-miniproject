<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class MoviePostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'migtorruco@gmail.com')->first();

        if (! $admin) {
            return;
        }

        $posts = [
            [
                'title' => 'Por que Inception sigue siendo un rompecabezas perfecto',
                'slug' => 'por-que-inception-sigue-siendo-un-rompecabezas-perfecto',
                'content' => 'Inception sigue fascinando porque mezcla accion, drama y ciencia ficcion sin subestimar al espectador. Nolan construye capas narrativas como si fueran niveles de sueno, y en cada nivel deja pistas visuales que recompensan nuevas visitas. Mas alla del trompo final, el verdadero corazon de la pelicula esta en el duelo de Cobb y su dificultad para soltar el pasado.',
            ],
            [
                'title' => 'Blade Runner 2049 y la soledad en un mundo hiperconectado',
                'slug' => 'blade-runner-2049-y-la-soledad-en-un-mundo-hiperconectado',
                'content' => 'Denis Villeneuve convierte la ciencia ficcion en poesia visual. Cada plano de Blade Runner 2049 transmite aislamiento, desde los silencios del agente K hasta los espacios inmensos donde nadie parece pertenecer. La pelicula plantea una pregunta poderosa: si nuestros recuerdos moldean nuestra identidad, que pasa cuando esos recuerdos son artificiales.',
            ],
            [
                'title' => 'Parasite: thriller social con ritmo impecable',
                'slug' => 'parasite-thriller-social-con-ritmo-impecable',
                'content' => 'Bong Joon-ho disecciona la desigualdad con humor negro y tension creciente. Parasite cambia de tono de forma magistral, pasando de comedia satirica a thriller sin perder coherencia. Su puesta en escena usa escaleras, niveles y arquitectura para mostrar, sin discursos obvios, la distancia entre clases sociales.',
            ],
            [
                'title' => 'Mad Max Fury Road: narrativa visual en estado puro',
                'slug' => 'mad-max-fury-road-narrativa-visual-en-estado-puro',
                'content' => 'George Miller demuestra que una persecucion puede ser una historia completa. Fury Road cuenta casi todo con imagen, movimiento y diseno sonoro. La pelicula no solo impresiona por su energia, tambien por su claridad narrativa: sabes siempre donde estan los personajes, que quieren y que arriesgan.',
            ],
            [
                'title' => 'Her y el romance en tiempos de inteligencia artificial',
                'slug' => 'her-y-el-romance-en-tiempos-de-inteligencia-artificial',
                'content' => 'Spike Jonze explora la intimidad desde la vulnerabilidad. Her imagina un futuro cercano creible, con tecnologia integrada a la rutina diaria y relaciones emocionales complejas. Lo mas valioso de la pelicula es su sensibilidad: habla de amor, duelo y crecimiento personal sin cinismo.',
            ],
            [
                'title' => 'El viaje de Chihiro: fantasia, identidad y crecimiento',
                'slug' => 'el-viaje-de-chihiro-fantasia-identidad-y-crecimiento',
                'content' => 'Hayao Miyazaki convierte el miedo infantil en aventura transformadora. Chihiro atraviesa un mundo extrano que representa inseguridades y responsabilidades de la vida real. Cada criatura y cada escenario refuerzan una idea central: crecer no es perder la inocencia, sino aprender a actuar con valentia y compasion.',
            ],
            [
                'title' => 'Whiplash: cuando la obsesion desplaza la pasion',
                'slug' => 'whiplash-cuando-la-obsesion-desplaza-la-pasion',
                'content' => 'Damien Chazelle retrata la delgada linea entre disciplina y destruccion personal. Whiplash no romantiza el abuso, lo expone con intensidad electrica a traves de montaje, ritmo y actuaciones feroces. El enfrentamiento entre Andrew y Fletcher refleja un dilema universal: cuanto estamos dispuestos a sacrificar por la excelencia.',
            ],
            [
                'title' => 'The Dark Knight y la evolucion del cine de superheroes',
                'slug' => 'the-dark-knight-y-la-evolucion-del-cine-de-superheroes',
                'content' => 'The Dark Knight marco un antes y un despues porque trato su historia como drama criminal de gran escala. El Joker de Heath Ledger funciona como fuerza caotica que obliga a Batman a cuestionar sus limites morales. La pelicula combina espectaculo con temas de justicia, miedo y responsabilidad publica.',
            ],
        ];

        foreach ($posts as $postData) {
            Post::updateOrCreate(
                ['slug' => $postData['slug']],
                [
                    'user_id' => $admin->id,
                    'title' => $postData['title'],
                    'content' => $postData['content'],
                ]
            );
        }
    }
}
