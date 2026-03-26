<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('landing page shows existing blog posts', function () {
    $user = User::factory()->create();

    $post = Post::factory()->for($user)->create([
        'title' => 'La elegancia visual de 1917',
        'slug' => 'la-elegancia-visual-de-1917',
    ]);

    $response = $this->get(route('landing'));

    $response
        ->assertOk()
        ->assertSee('Blog de Peliculas')
        ->assertSee($post->title)
        ->assertSee(route('posts.show', ['post' => $post->slug]), false);
});

test('visitor can open a post detail page by slug', function () {
    $post = Post::factory()->create([
        'title' => 'Arrival y el lenguaje como destino',
        'slug' => 'arrival-y-el-lenguaje-como-destino',
        'content' => 'Texto del post sobre Arrival',
    ]);

    $this->get(route('posts.show', ['post' => $post->slug]))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('Texto del post sobre Arrival');
});
