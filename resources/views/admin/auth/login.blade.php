@extends('layouts.blog')

@section('title', 'Login administrador')

@section('content')
    <section class="card" style="max-width: 520px; margin: 0 auto;">
        <h1>Acceso de Administrador</h1>
        <p style="color: var(--muted);">Inicia sesion para gestionar los posts del blog.</p>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Correo</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contrasena</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group" style="grid-template-columns: auto 1fr; align-items: center; gap: 0.6rem;">
                <input id="remember" type="checkbox" name="remember" style="width: auto;">
                <label for="remember" style="margin: 0;">Recordarme</label>
            </div>

            <button type="submit" class="btn">Entrar</button>
        </form>
    </section>
@endsection
