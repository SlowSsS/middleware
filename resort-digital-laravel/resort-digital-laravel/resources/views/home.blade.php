@extends('layouts.app')

@section('title', 'Inicio - Resort Digital')

@section('content')
    <div class="card">
        <h1>Bienvenido al Resort Digital</h1>
        <p>
            Explora nuestras instalaciones. El acceso a cada zona está controlado por nuestros
            middlewares de seguridad (los "porteros" virtuales) según tu estado de sesión, tu edad y tu rol.
        </p>

        <div class="grid">
            <div class="zone">
                <span class="tag">Requiere sesión</span>
                <h3>Habitación del Cliente</h3>
                <p>Zona privada para huéspedes registrados en el resort.</p>
                <a href="{{ route('panel') }}" class="btn-primary">Ir al Panel</a>
            </div>

            <div class="zone">
                <span class="tag">Sesión + 18 años</span>
                <h3>Casino</h3>
                <p>Sala de juegos exclusiva para huéspedes mayores de edad.</p>
                <a href="{{ route('casino') }}" class="btn-primary">Entrar al Casino</a>
            </div>

            <div class="zone">
                <span class="tag">Sesión + Admin</span>
                <h3>Oficina de Dirección</h3>
                <p>Área restringida únicamente para administradores del resort.</p>
                <a href="{{ route('admin') }}" class="btn-primary">Ir a Dirección</a>
            </div>
        </div>
    </div>
@endsection
