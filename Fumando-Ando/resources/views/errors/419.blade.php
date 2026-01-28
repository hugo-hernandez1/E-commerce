@extends('errors::minimal')

@section('title', __('Page Expired'))
@section('code', '419')
@section('message', __('Page Expired'))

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
                <h1 class="fumando-ando-distributions">419</h1>
                <p class="fumando-ando-distributions"> <span class="text-danger">Opps!</span> Page Expired.</p>
                <p class="fumando-ando-distributions">
                    La página ha expirado debido a la inactividad.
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