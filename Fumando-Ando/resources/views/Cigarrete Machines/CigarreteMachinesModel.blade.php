@extends('layouts.master')
@section('title', 'Ciagarette Machines Model')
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
        return confirm("Are you sure you don't want to show this machine");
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
          <img id="imagen-preview" class="img-fluid image-placeholder-3 " alt="Previsualización de la foto" src="{{ asset($model->image) }}">
        </div>
        <!-- Columna del nombre y descripción -->
        <div class="col-lg-4 col-md-6 col-sm-5">
          <div class="nombre-textbox" contenteditable="false" id="nombre" name="nombre">{{$model->name}}</div>
          <div class="descripcion-textbox dymanic-text" contenteditable="false" id="descripcion" name="descripcion" readonly><?php echo $model->description;?></div>    
        </div>
        <!-- Columna del precio, categoría y cantidad -->
        <div class="col-lg-4 col-md-3 col-sm-4 " style="align-items: center;">
          
          
          <label class="labels">Max. Num. Prods:</label>
          <input type="text" class="nombre-textbox" placeholder="<?php echo $model->max_capacity_prods; ?>" id="price" name="price" readonly>
          <br>
          <form action="/cigarrette_machines_model/{{$model->id}}" method="POST">
          <label class="labels">Price:</label>
          <input type="text" class="nombre-textbox" value="{{ $model->rent_price }}" id="price" name="price" readonly>
          <br>
            <div class="q">
                @if (count($errors) > 0)
                    <ul>
                    @foreach ($errors->all() as $error)
                    <li class="errores">{{ $error }}</li>
                    @endforeach
                    </ul>
                @endif
            </div>
            @csrf
            @if (Auth::user()->type === 'PrivateCustomer')
              <input class="btn1" type="submit" name="Crear" value="Rent"> 
            @endif
            
          </form>
          @if(Auth::user()->type === 'Admin')
            <form action="/cigarrette_machines_model/{{$model->id}}/editModel" method="GET">
              @csrf
              <input class="btn1" type="submit" name="Editar" value="Edit">
            </form>
            @if ($model->is_active == 1)
              <form action="/cigarrette_machines_model/{{$model->id}}" method="POST">
                @csrf
                @method('DELETE')
                <input class="btn1-danger" type="submit" name="Eliminar" value="Desactivate" onclick="return confirmDelete()">
              </form>
              @else
              <form action="/cigarrette_machines_model/{{$model->id}}" method="POST">
                @csrf
                @method('PUT')
                <input class="btn1" style="background:blue; color:white;" type="submit" name="Activar" value="Activate">
              </form>
            
            @endif
            
          @endif
        </div>
      </div>
    </div>
  </body>
@endsection
