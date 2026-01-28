<!-- resources/views/Cigarrete Machines/CigarreteMachinesModels.blade.php -->
@extends('layouts.master')
@section('title', 'Cigarette Machines Models')
@section('content')

  <script>
    function showSuccessPopup() {
      var successMessage = "{{ session('error') }}";
      if (successMessage) {
        // Mostrar la ventana emergente nativa del navegador
        if (confirm(successMessage)) {
        }
        // Limpiar la variable de sesión después de mostrar el mensaje
        "{{ session()->forget('error') }}";
      }
    }
    window.onload = showSuccessPopup;
  </script>

  <head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProds.css">
  </head>
  <body>
    <!-- Contenedor del rectángulo -->
    <div class="rectangle-container2" id="rectangle">
      <!-- Primera fila de productos -->
      <div class="row">
        @foreach($maquinas as $p)
        <div class="col-h col-xl-3 col-md-4 col-sm-4 col-6">
              <a href="{{ route('CigarreteMachinesModel.show', ['id' => $p->id]) }}">
                  <!-- Contenido de cada celda de la primera fila -->
                  <img class="image-placeholder-3" src="{{ asset($p['image']) }}" alt="{{ $p['image'] }}">
                  <br>
                  <label class="name">{{ $p->name}}</label>
                  <br>
                  @if ($p->is_active == 1)
                    <label class="price"> {{ $p->rent_price }}€</label>
                  @else
                    <label class="price" style="text-decoration: line-through;"> {{ $p->rent_price }}€</label>
                  
                  @endif
                  
            </a>
          </div>
        @endforeach
      </div>
    </div>


    <div class="pagination justify-content-center">
      {{ $maquinas->links() }}
    </div> 
  </body>

@endsection
