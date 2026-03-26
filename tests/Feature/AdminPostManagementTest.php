<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guest is redirected to admin login for protected routes', function () {
    $this->get(route('admin.posts.index'))
        ->assertRedirect(route('login'));
});

test('admin can login and perform post crud actions', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('secret1234'),
    ]);

    $this->post(route('admin.login'), [
        'email' => 'admin@example.com',
        'password' => 'secret1234',
    ])->assertRedirect(route('admin.posts.index'));

    $this->assertAuthenticatedAs($admin);

    $this->post(route('admin.posts.store'), [
        'title' => 'Analisis de Dune Parte Dos',
        'slug' => 'analisis-de-dune-parte-dos',
        'content' => 'Un analisis completo de Dune Parte Dos y su construccion epica.',
    ])->assertRedirect(route('admin.posts.index'));

    $post = Post::where('slug', 'analisis-de-dune-parte-dos')->first();

    expect($post)->not->toBeNull();

    $this->put(route('admin.posts.update', $post), [
        'title' => 'Analisis de Dune Parte Dos actualizado',
        'slug' => 'analisis-de-dune-parte-dos-actualizado',
        'content' => 'Texto actualizado del post.',
    ])->assertRedirect(route('admin.posts.index'));

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'slug' => 'analisis-de-dune-parte-dos-actualizado',
    ]);

    $this->delete(route('admin.posts.destroy', $post))
        ->assertRedirect(route('admin.posts.index'));

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});
