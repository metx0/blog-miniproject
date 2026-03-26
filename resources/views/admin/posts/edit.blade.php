@extends('layouts.blog')

@section('title', 'Editar post')

@section('content')
    <section class="card" style="max-width: 860px;">
        <h1>Editar post</h1>
        <p style="color: var(--muted);">Modifica el contenido y guarda los cambios.</p>

        <form method="POST" action="{{ route('admin.posts.update', $post) }}">
            @csrf
            @method('PUT')
            @include('admin.posts._form', ['post' => $post])
        </form>
    </section>
@endsection
