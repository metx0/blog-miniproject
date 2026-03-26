@extends('layouts.blog')

@section('title', 'Blog de peliculas | Inicio')

@push('styles')
<style>
    .hero {
        margin-bottom: 1.3rem;
    }

    .hero p {
        color: var(--muted);
        max-width: 70ch;
    }

    .post-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .post-card h2 {
        font-size: 1.45rem;
    }

    .post-meta {
        color: var(--muted);
        font-size: 0.92rem;
        margin-bottom: 0.55rem;
    }

    .read-link {
        font-weight: 700;
        color: var(--brand-dark);
        text-decoration: none;
    }

    .pagination {
        margin-top: 1rem;
        display: flex;
        justify-content: space-between;
        gap: 1rem;
    }
</style>
@endpush

@section('content')
    <section class="hero card">
        <h1>Blog de Peliculas</h1>
        <p>
            Analisis, recomendaciones y curiosidades de cine. Explora nuestras entradas y abre cada post para
            leer el articulo completo.
        </p>
    </section>

    <section class="post-grid">
        @forelse ($posts as $post)
            <article class="card post-card">
                <h2>{{ $post->title }}</h2>
                <p class="post-meta">
                    Publicado {{ $post->created_at?->diffForHumans() ?? 'recientemente' }}
                </p>
                <p>{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>
                <a class="read-link" href="{{ route('posts.show', ['post' => $post->slug]) }}">Leer post</a>
            </article>
        @empty
            <article class="card">
                <h2>No hay posts publicados</h2>
                <p>Corre los seeders para cargar contenido inicial del blog.</p>
            </article>
        @endforelse
    </section>

    @if ($posts->hasPages())
        <div class="pagination">
            @if ($posts->onFirstPage())
                <span class="btn-ghost" aria-disabled="true">Anterior</span>
            @else
                <a class="btn-ghost" href="{{ $posts->previousPageUrl() }}">Anterior</a>
            @endif

            @if ($posts->hasMorePages())
                <a class="btn" href="{{ $posts->nextPageUrl() }}">Siguiente</a>
            @else
                <span class="btn-ghost" aria-disabled="true">Siguiente</span>
            @endif
        </div>
    @endif
@endsection
