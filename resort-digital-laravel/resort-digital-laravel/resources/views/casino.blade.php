@extends('layouts.app')

@section('title', 'Casino - Resort Digital')

@section('content')
    <div class="card">
        <h1>Casino del Resort</h1>
        <p>
            Bienvenido a la sala de juegos exclusiva para adultos, <strong>{{ auth()->user()->name }}</strong>.
        </p>
        <p>
            Has superado los controles de autenticación (<code>CheckAuth</code>) y mayoría de edad
            (<code>CheckAge</code>: {{ auth()->user()->age }} años). ¡Disfruta con responsabilidad!
        </p>
    </div>
@endsection
