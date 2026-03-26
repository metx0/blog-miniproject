@extends('layouts.blog')

@section('title', $post->title)

@section('content')
    <article class="card">
        <h1>{{ $post->title }}</h1>
        <p style="color: var(--muted);">
            Publicado {{ $post->created_at?->format('d/m/Y H:i') }}
        </p>

        <p style="white-space: pre-line;">{{ $post->content }}</p>

        <a href="{{ route('landing') }}" class="btn-ghost">Volver al inicio</a>
    </article>
@endsection
