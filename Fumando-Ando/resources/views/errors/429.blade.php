@extends('errors::minimal')

@section('title', __('Too Many Requests'))
@section('code', '429')
@section('message', __('Too Many Requests'))

@section('content')
    <head>
        <link rel="stylesheet" type="text/css" href="/css/Error.css">
    </head>
    <body>
        <!-- Contenedor del rectángulo -->
        <div class="rectangle-container" id="rectangle">
            <!-- Texto -->
            <div class="d-flex align-items-center justify-content-center vh-100">
            <div class="text-center">
                <h1 class="fumando-ando-distributions">429</h1>
                <p class="fumando-ando-distributions"> <span class="text-danger">Opps!</span> Too Many Requests</p>
                <p class="fumando-ando-distributions">
                    Has realizado demasiadas solicitudes a esta página
                  </p>
                <a href="/" class="btn btn-primary">Go Home</a>
            </div>
        </div>
        </div>
        @if(session('success'))
            <script>
                alert("{{ session('success') }}");
                "{{ session()->forget('success') }}";
            </script>
        @endif

        <!-- Agregar un script para activar la animación después de un retraso -->
        <script>
            window.onload = function() {
                var rectangle = document.getElementById('rectangle');
                rectangle.classList.add('visible');
            };
        </script>
    </body>