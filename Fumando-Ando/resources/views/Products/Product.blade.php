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
          alert(successMessage);
          window.location.href = "{{ route('home') }}";
          // Limpiar la variable de sesión después de mostrar el mensaje
          "{{ session()->forget('success') }}";
        }
      }
      function confirmDelete() {
        return confirm("¿Estás seguro de que quieres eliminar este producto?");
      }
      // Llamar a la función para mostrar la ventana emergente cuando se cargue la página
      window.onload = showSuccessPopup;
    </script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProd.css">
  </head>
  <body>
    <!-- Contenedor del rectángulo -->
    <div class="rectangle-container2" id="rectangle">
      <!-- Primera fila de productos -->
      <div class="row">
        <!-- Columna de la imagen -->
        <div class="col-lg-4 col-md-3 col-sm-3">
          <img id="imagen-preview" class="img-fluid image-placeholder-3 " alt="Previsualización de la foto" src="{{ asset($product->image) }}">
        </div>
        <!-- Columna del nombre y descripción -->
        <div class="col-lg-4 col-md-6 col-sm-5">
          <div class="nombre-textbox" contenteditable="false" id="nombre" name="nombre">{{$product->name}}</div>
          <div class="descripcion-textbox dymanic-text" contenteditable="false" id="descripcion" name="descripcion" readonly><?php echo $product->description; ?></div>    
          @if (Auth::check() && Auth::user()->type === 'Admin')
            <form action="/product/{{$product->id}}/edit" method="GET">
              <button type="submit" class="btn1">Modify</button>
            </form>
          @endif
        </div>
        <!-- Columna del precio, categoría y cantidad -->
        <div class="col-lg-4 col-md-3 col-sm-4 " style="align-items: center;">
          
          
          @if(Auth::check() && Auth::user()->type === 'Tobaccionist')
          
            <label class="labels">Price:</label>
            <br>
            @if($offer)
              <input type="text" class="nombre-textbox" placeholder="<?php echo round(($product->tobbaconistsPrice*(1-($offer->discount)/100)),2)."€"; ?>" id="price" name="price" readonly>
            @else
              <input type="text" class="nombre-textbox" placeholder="<?php echo $product->tobbaconistsPrice; ?>" id="price" name="price" readonly>
            @endif
        @elseif(Auth::check() && Auth::user()->type === 'PrivateCustomer')
            <label class="labels">Price:</label>
            <br>
            @if($offer)
              <input type="text" class="nombre-textbox" placeholder="<?php echo round(($product->privateCustPrice*(1-($offer->discount)/100)),2)."€"; ?>" id="price" name="price" readonly>
            @else
              <input type="text" class="nombre-textbox" placeholder="<?php echo $product->privateCustPrice; ?>" id="price" name="price" readonly>
            @endif
        @else
            <label class="labels">Tobacconist price:</label>
            <br>
            <input type="text" class="nombre-textbox" placeholder="<?php echo $product->tobbaconistsPrice; ?>" id="price" name="price" readonly>
            <br>
            <label class="labels">Customer price:</label>
            <br>
            <input type="text" class="nombre-textbox" placeholder="<?php echo $product->privateCustPrice; ?>" id="price" name="price" readonly>
        @endif
          <br>
          <label class="labels">Category:</label>
          <br>
          <input type="text" class="nombre-textbox" placeholder="{{$product->category->name}}"  id="category" name="category" readonly>
          <br>
          @if (Auth::check() && Auth::user()->type === 'Admin')
            <label class="labels">Stock:</label>
            <br>
            <input type="text" class="nombre-textbox" placeholder="{{$product->stock}}" id="stock" name="stock" readonly>
            <br>
            <form action="/product/{{$product->id}}" method="POST" onsubmit="return confirmDelete()">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn1-danger">Delete</button>
            </form>
            <br>
          @endif
          @if (Auth::check() && Auth::user()->type != 'Admin')
            <form action="/product/{{$product->id}}" method="POST">
              <div class="q">
                  <label class="labels">Qunatity:</label>
                  @if (count($errors) > 0)
                      <ul>
                      @foreach ($errors->all() as $error)
                      <li class="errores">{{ $error }}</li>
                      @endforeach
                      </ul>
                  @endif
                  <br>
                  <input type="number" name="quantity" id="quantity" class="{{ $errors->has('quantity') ? 'name-error' : 'nombre-textbox' }}"min="1" max="{{$product->stock}}">
              </div>
              @csrf
              <input class="btn1" type="submit" name="Crear" value="Add to cart"> 
            </form>
          @endif
        </div>
      </div>
    </div>
  </body>
@endsection
