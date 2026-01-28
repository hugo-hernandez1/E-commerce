@extends('layouts.master')
@section('title', 'Add Model')
@section('content')
  <head>
  <link rel="stylesheet" type="text/css" href="/css/addProd.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script>
      function previsualizarFoto(event) {
        var input = event.target;
        var reader = new FileReader();
        reader.onload = function(){
          var imagen = document.getElementById('imagen-preview');
          imagen.src = reader.result;
          imagen.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
      }
      // Función para mostrar la ventana emergente si existe un mensaje de éxito en la sesión
      function showSuccessPopup() {
          var successMessage = "{{ session('success') }}";
          if (successMessage) {
              // Mostrar la ventana emergente nativa del navegador
              if (confirm(successMessage)) {
                  // Si el usuario hace clic en "Aceptar", redirige a otra página o realiza otra acción
                  window.location.href = "{{ route('home') }}";
              }
              // Limpiar la variable de sesión después de mostrar el mensaje
              "{{ session()->forget('success') }}";
          }
      }

      // Llamar a la función para mostrar la ventana emergente cuando se cargue la página
      window.onload = showSuccessPopup;
    </script>
  </head>
  <body>
  <form action="/cigarrette_machines_model/create" method="POST" enctype="multipart/form-data">
    {{-- Error messages --}}
      
      <!-- Contenedor del rectángulo -->
      <div class="rectangle-container2" id="rectangle">
        <div class = "row">
          <div class="col-4">
            @csrf
            <img id="imagen-preview" class="img2" style="display: none;" alt="Previsualización de la foto">
            <input type="file" class="{{ $errors->has('image') ? 'btn1-error' : 'btn1' }}" name="image" accept="image/png, image/jpeg" onchange="previsualizarFoto(event)">
            <br>
            @if (count($errors) > 0)
              <ul>
              @foreach ($errors->all() as $error)
              <li class="errores">{{ $error }}</li>
              @endforeach
              </ul>
            @endif
          </div>
          <div class="col-4">
          <textarea class="{{ $errors->has('nombre') ? 'name-error' : 'nombre-textbox' }}"contenteditable="true"id="nombre"name="nombre"placeholder="Name...">{{ old('nombre', '') }}</textarea>
          <br>
          <textarea class="{{ $errors->has('descripcion') ? 'descripcion-error' : 'descripcion-textbox' }}" contenteditable="true" id="descripcion" name="descripcion" placeholder="Description...">{{ old('descripcion', '') }}</textarea> 
          <br>
          <input class="btn1" type="submit" name="Crear" value="Create Model"> 
          </div>
        
          <div class="col-4">
            <label class="titulos" for="max_capacity_prods">Max num. Prods:</label>
            <br>
            <input type="number" name="max_capacity_prods" id="max_capacity_prods" class="{{ $errors->has('max_capacity_prods') ? 'name-error' : 'nombre-textbox' }}" min="0" value="{{old('stock')}}">
            <br>
            <label class="titulos" for="price">Price:</label>
            <br>
            <input type="number" name="price" id="price" class="{{ $errors->has('price') ? 'name-error' : 'nombre-textbox' }}" min="0" step="0.01" value="{{old('pricePrivCust')}}" >
            <br>
          </div>
        </div>
        
      </div>
    </form>
  </body>
@endsection
