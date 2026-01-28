@extends('layouts.master')
@section('title', 'See Products')
@section('content')

  <script>


      function confirmAndGoBack() {
        if (confirm("¿Estás seguro de que quieres cancelar y volver atrás?")) {
          window.location.href = '/cigarrette_machines';
          confirm();
        }
      }
      var categorias = JSON.parse('<?php echo json_encode($categorias); ?>');
  </script>

  <head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showrelatedProds.css">
    <link rel="stylesheet" type="text/css" href="/css/editProdsInMachine.css">
  </head>
  <body>
  <div class="container">
      <img id="imgFiltrNoAct" src="/imgs/FiltroNoAct.png" class="img-filtr" alt="">
      <img id="imgFiltrAct" src="/imgs/FiltroAct.png" class="img-filtr" alt="" style="display: none;">
      <div id="menuPrincipal" class="manu-square">
        <button id="CategoriesButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-secondary menu-option dropdown-toggle">Categories</button>
        <button id="OrderButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-secondary menu-option dropdown-toggle">Order by</button>
        <button type="submit" id="ClearButton" class="btn btn-secondary menu-option">Clear all</button>
      </div>
      <div id="menuSecundarioCategoria" class="dropdown-menu" style="display: none;">
        @foreach($categorias as $categoria)
          <input type="checkbox" name="categoria" id="categoria_{{ $categoria->id }}" value="{{ $categoria->id }}">
          <label for="categoria_{{ $categoria->id }}" class="btn btn-secondary menu-option">{{ $categoria->name }}</label>
        @endforeach
      </div>
      <div id="menuSecundarioOrdenar" class="dropdown-menu" style="display: none;">
        <label id="order_by_nombre" class="btn btn-secondary menu-option"></label>
      </div>
    <div class="row">
      <div class="col-9" >
        <div class="container">
          
            <!-- Rectángulo principal -->

              <div class="title-container container-fluid" id="rectangle">
                <div class="d-flex align-items-center">
                  <span class="title-name text-wrap">RELATED PRODUCTS</span>
                </div>
              </div>
        </div>

          
          <!-- Contenedor del rectángulo -->
          <div class="rectangle-container2" id="rectangle">
            <!-- Primera fila de productos -->
            <div class="row">
              @foreach($machineProducts as $p)
                <div class="col-xl-3 col-md-4 col-sm-4 col-6" data-producto-id="{{ $p->id }}">
                      <!-- Contenido de cada celda de la primera fila -->
                      <img class="image-placeholder-3" src="{{ asset($p['image']) }}" alt="{{ $p['image'] }}">
                      <label class="name">{{ $p->name}}</label>
                      <label class="category">{{ $p->category->name }}</label>
                </div>
              @endforeach
              
            </div>
            
          </div>


          <div class="pagination justify-content-center">
            {{ $machineProducts->links() }}
            <a type="button" href="/cigarrette_machines" class="btn btn-danger">Return</a>
          </div>
      </div>
      <div class="col-3">
          <span class="title-name text-break hidde">SELECTED PRODUCTS:</span>
        <div class="counter container-fluid space" id="contador">
            <span class="title-name " id="texto-contador">/{{$machine->machines_model->max_capacity_prods}}</span>
        </div>
      </div>
    </div>
  </div>
  <script src="{{asset('js/filtrosProductosMaquinas.js') }}"></script>
    
  </body>



  <script>
  var actId= "{{ $machine->id }}";
  window.onload = function() {
    var successMessage = "{{ session('success') }}";
    var errorMessage = "{{ session('error') }}";
    if (errorMessage) {
      // Mostrar la ventana emergente nativa del navegador
      confirm(errorMessage);

      // Limpiar la variable de sesión después de mostrar el mensaje
      "{{ session()->forget('error') }}";
    }
    document.getElementById('texto-contador').textContent = {{$productosSeleccionados}}+' / '+{{$machine->machines_model->max_capacity_prods}};
    if(selectedProducts.length > {{$machine->machines_model->max_capacity_prods}}){
      document.getElementById('contador').className = 'counter-error container-fluid';
    }


  };




  
    
</script>






@endsection