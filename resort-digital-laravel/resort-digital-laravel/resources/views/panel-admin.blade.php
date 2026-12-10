@extends('layouts.app')

@section('title', 'Panel de Administración - Resort Digital')

@section('content')
    <div class="card">
        <h1>Oficina de Dirección</h1>
        <p>
            Bienvenido a la zona de administración, <strong>{{ auth()->user()->name }}</strong>.
        </p>
        <p>
            Has superado los controles de autenticación (<code>CheckAuth</code>) y permisos de administrador
            (<code>CheckAdmin</code>). Solo el personal directivo del resort tiene acceso a esta sala.
        </p>
    </div>
@endsection
