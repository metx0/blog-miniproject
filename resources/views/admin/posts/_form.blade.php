@php
    $isEditing = isset($post);
@endphp

<div class="form-group">
    <label for="title">Titulo</label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $post->title ?? '') }}"
        required
    >
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="slug">Slug (url del post)</label>
    <input
        id="slug"
        type="text"
        name="slug"
        value="{{ old('slug', $post->slug ?? '') }}"
        required
    >
    @error('slug')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="content">Contenido</label>
    <textarea id="content" name="content" required>{{ old('content', $post->content ?? '') }}</textarea>
    @error('content')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div style="display: flex; gap: 0.6rem; align-items: center; flex-wrap: wrap;">
    <button type="submit" class="btn">{{ $isEditing ? 'Guardar cambios' : 'Publicar post' }}</button>
    <a href="{{ route('admin.posts.index') }}" class="btn-ghost">Cancelar</a>
</div>

@push('scripts')
<script>
    (() => {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        if (!titleInput || !slugInput) {
            return;
        }

        let userTouchedSlug = Boolean(slugInput.value.trim());

        slugInput.addEventListener('input', () => {
            userTouchedSlug = slugInput.value.trim().length > 0;
        });

        titleInput.addEventListener('input', () => {
            if (userTouchedSlug) {
                return;
            }

            const slug = titleInput.value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            slugInput.value = slug;
        });
    })();
</script>
@endpush
