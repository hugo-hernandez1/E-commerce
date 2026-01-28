@extends('layouts.master')
@section('title', 'Products')
@section('content')
  <head>
    <script>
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
      function confirmDelete() {
        return confirm("Are you sure you want to delete this product?");
      }
      // Llamar a la función para mostrar la ventana emergente cuando se cargue la página
      window.onload = showSuccessPopup;

      const imagenInput = document.getElementById('photo');

      // Obtener el elemento de previsualización de imagen
      const imagenPreview = document.getElementById('imagen-preview');
      // Escuchar cambios en el input de imagen
      imagenInput.addEventListener('change', function() {
          // Verificar si se seleccionó algún archivo
          if (imagenInput.files && imagenInput.files[0]) {
              // Crear un objeto URL para la imagen seleccionada
              const imagenURL = URL.createObjectURL(imagenInput.files[0]);
              
              // Mostrar la previsualización de la imagen seleccionada
              imagenPreview.src = imagenURL;
          }
      });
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
    </script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProd.css">
  </head>
  <body>
  <form action="/product/{{$product->id}}/edit" method="POST" onsubmit="return confirmDelete()" enctype="multipart/form-data">
    <!-- Contenedor del rectángulo -->
    <div class="rectangle-container2" id="rectangle">
        @csrf
            @method('PUT')
      <!-- Primera fila de productos -->
      <div class="row">
        <!-- Columna de la imagen -->
        <div class="col-4">
          <img id="imagen-preview" class="img-fluid image-placeholder-3 " alt="Previsualización de la foto" src="{{ asset($product->image) }}">
          <input type="file" class="{{ $errors->has('image') ? 'btn1-error' : 'btn1' }}" name="photo" accept="image/png, image/jpeg" onchange="previsualizarFoto(event)">
          @if (count($errors) > 0)
            <ul>
            @foreach ($errors->all() as $error)
            <li class="errores">{{ $error }}</li>
            @endforeach
            </ul>
          @endif
        </div>
        <!-- Columna del nombre y descripción -->
        <div class="col-4">
          <textarea  class="{{ $errors->has('nombre') ? 'name-error' : 'nombre-textbox' }}" contenteditable="true" id="nombre" name="nombre">{{old('nombre',$product->name)}}</textarea> 
          <textarea class="{{ $errors->has('descripcion') ? 'descripcion-error' : 'descripcion-textbox' }}" contenteditable="true" id="descripcion" name="descripcion">{{old('descripcion',$product->description)}}</textarea> 
          <button type="submit" class="btn1">Modify</button>
        </div>
        <!-- Columna del precio, categoría y cantidad -->
        <div class="col-4" style="align-items: center;">
          
          <label class="labels">Tobacconist price:</label>
          <input type="number" name="pricePrivCust" id="pricePrivCust" class="{{ $errors->has('pricePrivCust') ? 'name-error' : 'nombre-textbox' }}" min="0" step="0.01" value="{{old('pricePrivCust',$product->privateCustPrice)}}">
          <label class="labels">Customer price:</label>
          <input type="number" name="priceTabacco" id="priceTabacco" class="{{ $errors->has('priceTabacco') ? 'name-error' : 'nombre-textbox' }}" value="{{old('priceTabacco',$product->tobbaconistsPrice)}}">
          <label class="labels">Category:</label>
          <select name="category" id="category" class="{{ $errors->has('category') ? 'name-error' : 'nombre-textbox' }}">
            <option value="">Select a category</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @if ($categoria->id == $product->category->id) selected @endif>{{ $categoria->name }}</option>
            @endforeach
          </select>

          <label class="labels">Stock:</label>
          <input type="number" name="stock" id="stock" value="{{old('stock',$product->stock)}}" class="{{ $errors->has('stock') ? 'name-error' : 'nombre-textbox' }}" min="0">
          
            
            
          
        </div>
      </div>
    </div>
    </form>
  </body>
@endsection
