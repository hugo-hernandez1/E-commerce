@extends('layouts.master')
@section('title', 'Fumando Ando')
@section('content')
    <head>
        <link rel="stylesheet" type="text/css" href="/css/Home.css">
    </head>
    <body>
        <!-- Contenedor del rectángulo -->
        <div class="rectangle-container" id="rectangle">
            <!-- Texto -->
            <p class="fumando-ando-distributions">FUMANDO ANDO   DISTRIBUTIONS</p>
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
@endsection
