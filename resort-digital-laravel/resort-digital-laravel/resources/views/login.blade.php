@extends('layouts.app')

@section('title', 'Iniciar Sesión - Resort Digital')

@section('content')
    <div class="card">
        <h1>Iniciar Sesión</h1>
        <p>Accede con tu cuenta de huésped o administrador para entrar a las zonas privadas del resort.</p>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="stack">
            @csrf
            <label>
                Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="usuario@resort.test">
            </label>

            <label>
                Contraseña
                <input type="password" name="password" required placeholder="••••••••">
            </label>

            <button type="submit" class="btn-primary">Entrar al Resort</button>
        </form>

        <h2>Usuarios de prueba (Seeder)</h2>
        <p>Todos tienen la contraseña <code>password</code>:</p>
        <table>
            <thead>
                <tr>
                    <th>Perfil</th>
                    <th>Email</th>
                    <th>Edad</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Director del Resort</td>
                    <td><code>admin@resort.test</code></td>
                    <td>35</td>
                    <td>Administrador</td>
                </tr>
                <tr>
                    <td>Cliente Adulto</td>
                    <td><code>adulto@resort.test</code></td>
                    <td>25</td>
                    <td>Usuario normal</td>
                </tr>
                <tr>
                    <td>Cliente Menor</td>
                    <td><code>menor@resort.test</code></td>
                    <td>16</td>
                    <td>Usuario normal</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
