@extends('layouts.app')

@section('title', 'Registro - Resort Digital')

@section('content')
    <div class="card">
        <h1>Registro de Huésped</h1>
        <p>Crea una nueva cuenta para acceder a tu habitación privada y demás instalaciones del resort.</p>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" class="stack">
            @csrf
            <label>
                Nombre completo
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Tu nombre">
            </label>

            <label>
                Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="tu@correo.com">
            </label>

            <label>
                Edad
                <input type="number" name="age" value="{{ old('age') }}" min="1" max="120" required placeholder="Ej: 22">
            </label>

            <label>
                Contraseña
                <input type="password" name="password" required placeholder="Mínimo 6 caracteres">
            </label>

            <button type="submit" class="btn-primary">Crear cuenta</button>
        </form>
    </div>
@endsection
