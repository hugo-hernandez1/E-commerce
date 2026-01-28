@extends('layouts.master')
@section('title', 'Order Machine Products')
@section('content')


  <head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProd.css">
  </head>
  <body>
    <!-- Contenedor del rectángulo -->
    <div class="rectangle-container2" id="rectangle">
      <!-- Primera fila de productos -->
      <div class="row">
        @foreach($MachineProducts as $p)
          <div class="col-3">
            <img class="image-placeholder-3" src="{{ asset($p['image']) }}" alt="{{ $p['image'] }}">
          </div>
          <div class="col-4 d-flex align-items-center justify-content-center">
            <div class="nombre-textbox" contenteditable="false" id="nombre" name="nombre" data-product-id="{{ $p->id }}">{{ $p->name }}</div>
          </div>

          <div class="col-4 d-flex align-items-center justify-content-center">
            <input type="number" name="quantity" id="quantity" data-product-id="{{ $p->id }}" class="{{ $errors->has('quantity') ? 'name-error' : 'nombre-textbox' }}"min="0" max="{{$p->stock}}" value="0">
          </div>
          <div class="col-1">
            
          </div>
        @endforeach
      </div>
    </div>
    <div class="pagination justify-content-center">
      {{ $MachineProducts->links() }}
        <form action="/cigarrette_machines/{{ $machine->id }}/order_products" onsubmit="return ConfirmUpdate()" method="POST">
          @csrf
          @method('POST')
          <input type="hidden" name="products" id="products">
          <button type="submit" class="btn btn-primary">Add To Cart</button>
        </form>
        <form>
        <button type="submit" class="btn btn-danger" onclick="confirmAndGoBack()">Cancel</button>
      </form>
    </div> 
   
  </body>
  <script>

    window.onload = function() {
      var ErrorMesaage = "{{ session('error') }}";
      var successMessage = "{{ session('success') }}";
      var previousUrl = sessionStorage.getItem('urlAnterior');
      // Verificar si la URL anterior es la misma que la actual
      if(previousUrl){
        var match = previousUrl.match(/cigarrette_machines\/(.*?)\/order_products/);

        if (match) {
          var actId= "{{ $machine->id }}";
          // Si la URL anterior es la misma que la actual, limpiar la sesión
          if(!(actId==match[1])){
            sessionStorage.removeItem('productQuantities');
          }
        }else{
          sessionStorage.removeItem('productQuantities');
        }
      }
      if (successMessage) {
        // Mostrar la ventana emergente nativa del navegador
        confirm(successMessage)
        sessionStorage.removeItem('productQuantities');
        window.location.href = "/";
        
                
        // Limpiar la variable de sesión después de mostrar el mensaje
        
      }
      if (ErrorMesaage) {
        // Mostrar la ventana emergente nativa del navegador
        confirm(ErrorMesaage)
        var errors = @json($errors->get('product_ids'));
        // Cambiar el color de los campos de entrada con errores a rojo
        errors.forEach(function(error) {
          var quantityInput = document.querySelector('input[name="quantity"][data-product-id="' + error + '"]');
          if (quantityInput) {
            quantityInput.className = 'name-error';
          }
        });
        // Limpiar la variable de sesión después de mostrar el mensaje
        "{{ session()->forget('error') }}";
      }
      var productQuantities = JSON.parse(sessionStorage.getItem('productQuantities')) || {};
      quantities.forEach(function(quantity) {
        var id = quantity.parentNode.previousElementSibling.querySelector('.nombre-textbox').getAttribute('data-product-id');
        if (productQuantities[id]) {
          quantity.value = productQuantities[id];
        }else{
          productQuantities[id] = 0;
        }
        var products = JSON.stringify(productQuantities);
        document.getElementById('products').value = products;
      });
      
      sessionStorage.setItem('urlAnterior', window.location.href);
      
    };



    var quantities = document.querySelectorAll('input[name="quantity"]');
    var productQuantities = JSON.parse(sessionStorage.getItem('productQuantities')) || {};

    quantities.forEach(function(quantity) {
      quantity.addEventListener('change', function() {
        var id = quantity.parentNode.previousElementSibling.querySelector('.nombre-textbox').getAttribute('data-product-id');
        quantity.value = parseInt(quantity.value);
        
        if (quantity.value < 0) {
          quantity.value = 0;
        }
        
        if (quantity.value > parseInt(quantity.max)) {
          quantity.value = quantity.max;
        }
        
        productQuantities[id] = quantity.value; // Almacena la cantidad utilizando el ID del producto como clave
        sessionStorage.setItem('productQuantities', JSON.stringify(productQuantities));
        document.getElementById('products').value = JSON.stringify(productQuantities);
      });

    });
    function ConfirmUpdate() {
        return confirm("¿Estás seguro de que quieres añadir estos productos?");
      }
      function confirmAndGoBack() {
        if (confirm("¿Estás seguro de que quieres cancelar y volver atrás?")) {
          window.location.href = '/cigarrette_machines';
          confirm("Se ha cancelado la operación");
          
        }
      }
    
    
</script>








@endsection

