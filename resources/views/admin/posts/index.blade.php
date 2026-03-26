@extends('layouts.blog')

@section('title', 'Panel de posts')

@push('styles')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .post-list {
        display: grid;
        gap: 0.8rem;
    }

    .post-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 0.9rem;
        align-items: center;
    }

    .post-row h2 {
        margin-bottom: 0.2rem;
        font-size: 1.2rem;
    }

    .post-actions {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        justify-content: flex-end;
    }

    @media (max-width: 720px) {
        .post-row {
            grid-template-columns: 1fr;
        }

        .post-actions {
            justify-content: flex-start;
        }
    }
</style>
@endpush

@section('content')
    <div class="toolbar">
        <h1>Administracion de Posts</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn">Nuevo post</a>
    </div>

    <section class="post-list">
        @forelse ($posts as $post)
            <article class="card post-row">
                <div>
                    <h2>{{ $post->title }}</h2>
                    <p style="color: var(--muted); margin-bottom: 0.4rem;">Slug: {{ $post->slug }}</p>
                    <a href="{{ route('posts.show', ['post' => $post->slug]) }}" class="btn-ghost">Ver post publico</a>
                </div>

                <div class="post-actions">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn-ghost">Editar</a>

                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('¿Eliminar este post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <article class="card">
                <h2>No hay posts registrados</h2>
                <p>Empieza creando tu primer post desde el panel.</p>
            </article>
        @endforelse
    </section>

    @if ($posts->hasPages())
        <div class="pagination" style="display: flex; justify-content: space-between; margin-top: 1rem;">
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
