@extends('layouts.blog')

@section('title', 'Nuevo post')

@section('content')
    <section class="card" style="max-width: 860px;">
        <h1>Crear nuevo post</h1>
        <p style="color: var(--muted);">Escribe una nueva entrada para el blog de peliculas.</p>

        <form method="POST" action="{{ route('admin.posts.store') }}">
            @csrf
            @include('admin.posts._form')
        </form>
    </section>
@endsection
