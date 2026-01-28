@extends('layouts.master')
@section('title', 'Change Products')
@section('content')

  <script>

      function ConfirmUpdate() {
        return confirm("Are you sure you want to update the products?");
      }
      function confirmAndGoBack() {
        if (confirm("Are you sure you want to cancel?")) {
          window.location.href = '/cigarrette_machines';
          confirm();
        }
      }
      var categorias = JSON.parse('<?php echo json_encode($categorias); ?>');
  </script>

  <head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProds.css">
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
      <div class="col-10" >
        <div class="container">
          
            <!-- Rectángulo principal -->

              <div class="title-container container-fluid" id="rectangle">
                <div class="d-flex align-items-center">
                  <span class="title-name dynamic-text text-wrap">ADD OR DELETE PRODUCTS OF YOUR MACHINE</span>
                </div>
              </div>
        </div>

          
          <!-- Contenedor del rectángulo -->
          <div class="rectangle-container2" id="rectangle">
            <!-- Primera fila de productos -->
            <div class="row">
              @foreach($productos as $p)
                  <div class="casilla col-h col-xl-3 col-md-4 col-sm-4 col-6"  data-producto-id="{{ $p->id }}">
                        <!-- Contenido de cada celda de la primera fila -->
                        <img class="image-placeholder-3" src="{{ asset($p['image']) }}" alt="{{ $p['image'] }}">
                        <br>
                        <label class="name dynamic-text">{{ $p->name}}</label>
                        <br>
                        <label class="category dynamic-text">{{ $p->category->name }}</label>
                </div>
              @endforeach
              
            </div>
            
          </div>


          <div class="pagination justify-content-center">
            {{ $productos->links() }}
            <form action="/cigarrette_machines/{{ $machine->id }}/edit_products" onsubmit="return ConfirmUpdate()" method="POST">
              @csrf
              @method('PUT')
              <input type="hidden" name="products" id="products" value="">
              <button type="submit" class="btn btn-primary">Save</button>
            </form>
            <form>
              <button type="submit" class="btn btn-danger" onclick="confirmAndGoBack()">Cancel</button>
            </form>
          </div>
      </div>
      <div class="col-2 dynamic-text ">
          <span class="title-name text-break hidde">SELECTED PRODUCTS:</span>
        <div class="counter container-fluid" id="contador">
            <span class="title-name" id="texto-contador">/{{$machine->machines_model->max_capacity_prods}}</span>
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
    var previousUrl = window.previousUrl;
    // Verificar si la URL anterior es la misma que la actual
    if(previousUrl){
      var match = previousUrl.match(/cigarrete_machines\/(.*?)\/edit_products/);
      if (match) {
        // Si la URL anterior es la misma que la actual, limpiar la sesión
        if(!(actId==match[1])){
          sessionStorage.removeItem('selectedProducts');
        }
      }
    }

    // Obtener todas las casillas de la tabla
    var casillas = document.querySelectorAll('.casilla');
    var selectedProducts = [];
    var sessionSelectedProducts = JSON.parse(sessionStorage.getItem('selectedProducts'));
    var selectedProducts= JSON.parse('{{ $machineProducts}}');
    if (sessionSelectedProducts === null) {
      var sessionSelectedProducts = selectedProducts;
    }else{
      var sessionSelectedProducts = JSON.parse(sessionStorage.getItem('selectedProducts'));
    }

    
    if (sessionSelectedProducts) {
      selectedProducts = sessionSelectedProducts;
      // Marcar las casillas correspondientes como seleccionadas
      selectedProducts.forEach(function(id) {
        var casilla = document.querySelector('.casilla[data-producto-id="' + id + '"]');
        if (casilla) {
          casilla.classList.add('selected');
          var selectedText = document.createElement('div');
          selectedText.textContent = 'selected';
          selectedText.classList.add('selected-text');
          casilla.appendChild(selectedText);
        }
      });
      document.getElementById('products').value = JSON.stringify(selectedProducts);
    }
    document.getElementById('texto-contador').textContent = selectedProducts.length+' / '+{{$machine->machines_model->max_capacity_prods}};
    if(selectedProducts.length > {{$machine->machines_model->max_capacity_prods}}){
      document.getElementById('contador').className = 'counter-error container-fluid';
    }

    // Iterar sobre cada casilla
    casillas.forEach(function(casilla) {
      // Manejar el evento de clic en cada casilla
      casilla.addEventListener('click', function() {
        var id = casilla.getAttribute('data-producto-id');
        for (var i = 0; i < selectedProducts.length; i++) {
          if (selectedProducts[i] == id) {
            selectedProducts.splice(i, 1);
          }
        }

        // Toggle de la clase 'selected'
        casilla.classList.toggle('selected');

        // Verificar si la casilla está seleccionada
        if (casilla.classList.contains('selected')) {
          selectedProducts.push(id);
          // Agregar el texto 'selected' encima de la casilla
          var selectedText = document.createElement('div');
          selectedText.textContent = 'selected'; // Cambiar por el nombre o información relevante del producto
          selectedText.classList.add('selected-text');
          casilla.appendChild(selectedText);
        } else {
          // Eliminar el ID de la variable de sesión
          var index = selectedProducts.indexOf(id);
          if (index !== -1) {
            selectedProducts.splice(index, 1);
          }
          // Eliminar el texto 'selected' si la casilla no está seleccionada
          var selectedText = casilla.querySelector('.selected-text');
          if (selectedText) {
            casilla.removeChild(selectedText);
          }
        }
          
        // Actualizar la variable de sesión con los IDs seleccionados
        sessionStorage.setItem('selectedProducts', JSON.stringify(selectedProducts));
        // Actualizar el campo oculto "products" en el formulario
        document.getElementById('products').value = JSON.stringify(selectedProducts);
        document.getElementById('texto-contador').textContent = selectedProducts.length+' / '+{{$machine->machines_model->max_capacity_prods}};
        if(selectedProducts.length > {{$machine->machines_model->max_capacity_prods}}){
          document.getElementById('contador').className = 'counter-error container-fluid';
        }else{
          document.getElementById('contador').className = 'counter container-fluid';
        }

      });
    });
  };




  
    
</script>






@endsection