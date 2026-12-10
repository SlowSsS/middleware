@extends('layouts.app')

@section('title', 'Panel de Usuario - Resort Digital')

@section('content')
    <div class="card">
        <h1>Habitación del Cliente</h1>
        <p>
            ¡Bienvenido a tu habitación privada, <strong>{{ auth()->user()->name }}</strong>!
        </p>
        <p>
            Has superado el control de autenticación (<code>CheckAuth</code>). Desde aquí puedes intentar acceder
            al resto de instalaciones del resort según tu edad ({{ auth()->user()->age }} años) y tu rol
            ({{ auth()->user()->is_admin ? 'Administrador' : 'Cliente estándar' }}).
        </p>
    </div>
@endsection
