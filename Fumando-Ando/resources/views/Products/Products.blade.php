@extends('layouts.master')
@section('title', 'Products')
@section('content')

  <script>
    function showSuccessPopup() {
      var successMessage = "{{ session('error') }}";
      if (successMessage) {
        // Mostrar la ventana emergente nativa del navegador
        alert(successMessage)
        // Limpiar la variable de sesión después de mostrar el mensaje
        "{{ session()->forget('error') }}";
      }
    }
    window.onload = showSuccessPopup;
    var categorias = JSON.parse('<?php echo json_encode($categorias); ?>');
  </script>

  <head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProds.css">
    
  </head>
  <body>
    
    <div class="container">
      <img id="imgFiltrNoAct" src="/imgs/FiltroNoAct.png" class="img-filtr" alt="">
      <img id="imgFiltrAct" src="/imgs/FiltroAct.png" class="img-filtr" alt="" style="display: none;">
      <div id="menuPrincipal" class="manu-square">
        <button id="CategoriesButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-secondary menu-option dropdown-toggle">Categories</button>
        <button id="PriceButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-secondary menu-option dropdown-toggle">Price</button>
        <button id="OrderButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-secondary menu-option dropdown-toggle">Order by</button>
        <button type="submit" id="ClearButton" class="btn btn-secondary menu-option">Clear all</button>
      </div>
      <div id="menuSecundarioCategoria" class="dropdown-menu" style="display: none;">
        @foreach($categorias as $categoria)
          <input type="checkbox" name="categoria" id="categoria_{{ $categoria->id }}" value="{{ $categoria->id }}">
          <label for="categoria_{{ $categoria->id }}" class="btn btn-secondary menu-option">{{ $categoria->name }}</label>
        @endforeach
      </div>
      <div id="menuSecundarioPrecio" class="dropdown-menu" style="display: none;">
        <input type="range" min="0" max="100" value="{{ $maxPriceParam ?? '0' }}" step="0.5" class="form-control-range" id="maxPriceSlider">
        <input type="number" id="maxPriceValue" value="{{ $maxPriceParam ?? '0' }}">
        <button type="button" class="btn btn-primary" id="applyPriceFilterButton">Apply</button>
      </div>
      <div id="menuSecundarioOrdenar" class="dropdown-menu" style="display: none;">
        <label id="order_by_precio" class="btn btn-secondary menu-option"></label>

        <label id="order_by_nombre" class="btn btn-secondary menu-option"></label>

      </div>
      
      <!-- Contenedor del rectángulo -->
      <div class="rectangle-container2" id="rectangle">
        <!-- Primera fila de productos -->
        <div class="row">
          @foreach($productos as $p)
            <div class="col-h col-xl-3 col-md-4 col-sm-4 col-6">
              <a href="{{ route('Product.show', ['id' => $p->id]) }}">
                    <!-- Contenido de cada celda de la primera fila -->
                    <img class="image-placeholder-3" src="{{ asset($p['image']) }}" alt="{{ $p['image'] }}">
                    <label class="name">{{ $p->name}}</label>
                    <label class="category">{{ $p->category->name }}</label>
                    
                    @if(!Auth::user() || Auth::user()->type === 'Admin')
                     <div id="mostrar ahorro">
                        <label class="price-strikethrough" id="price1"> <?php echo $p->privateCustPrice."€"; ?></label>
                      </div>
                      <label class="price" id="price2"> <?php echo $p->	tobbaconistsPrice."€"; ?></label>
                    @elseif(Auth::user()->type === 'PrivateCustomer')
                      @if($offer)
                        <label class="price-strikethrough" id="price1"> <?php echo"(".$p->privateCustPrice."€)"; ?></label>
                        <label class="discount" id="price1"> <?php echo ($offer->discount)."%"; ?></label>
                        <label class="price" id="price1"> <?php echo round(($p->privateCustPrice*(1-($offer->discount)/100)),2)."€"; ?></label>
                        
                      @else
                        <label class="price" id="price1"> <?php echo $p->privateCustPrice."€"; ?></label>
                      @endif
                    @elseif(Auth::user()->type === 'Tobaccionist')
                    @if($offer)
                        <label class="price-strikethrough" id="price1"> <?php echo"(".$p->tobbaconistsPrice."€)"; ?></label>
                        <label class="discount" id="price1"> <?php echo ($offer->discount)."%"; ?></label>
                        <label class="price" id="price1"> <?php echo round(($p->tobbaconistsPrice*(1-($offer->discount)/100)),2)."€"; ?></label>
                        
                      @else
                        <label class="price" id="price1"> <?php echo $p->tobbaconistsPrice."€"; ?></label>
                      @endif
                    @endif
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>


    <div class="pagination justify-content-center">
      {{ $productos->links() }}
    </div> 
    <script src="{{asset('js/filtrosProductos.js') }}">
    </script>
  </body>








@endsection

