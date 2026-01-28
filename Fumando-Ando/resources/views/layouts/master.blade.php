<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/Master.css">
    <link rel="icon" href="/imgs/Logo.png">
    <style>
        .user-img {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: cover;
        }
        .cart-icon {
            width: 50px; /* Tamaño moderadamente grande */
            height: 50px; /* Tamaño moderadamente grande */
            background-color: #007bff; /* Fondo azul de Bootstrap */
            color: white; /* Texto en blanco */
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%; /* Forma circular */
        }
        .cart-icon img {
            width: 60%; /* Tamaño de la imagen dentro del icono */
            height: auto;
        }
        .navbar .btn-primary {
            background-color: #007bff; /* Fondo azul para el botón */
            border: none;
        }
        .navbar .dropdown-menu {
            background-color: white !important;
            border: 1px solid #ddd !important; /* Opcional: Añade un borde para resaltar el dropdown */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark menu-color">
        <ul class="navbar-nav mr-auto">
            <form class="nav-item form-inline" action="/products" method="GET">
                <input class="nav-item form-control" type="text" name="name" placeholder="Find by name">
            </form>
            <a class="nav-link dynamic-text-master" href="/about">About Us</a>
            <a class="nav-link dynamic-text-master" href="/contact">Contact Us</a>
        </ul>
        <ul class="navbar-nav mr-auto">
            
            <a class="navbar-brand" href="/">
                <div class="logo-container">
                    <img src="/imgs/Logo.png" alt="Logo" class="logo img-fluid">
                </div>

            </a>      
        
        </ul>
        
        <ul class="navbar-nav dynamic-text-master">
            @guest
                <li class="nav-item">
                    <a class="nav-link dynamic-text-master" href="/login">Log In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link dynamic-text-master" href="/register">Register</a>
                </li>
            @else
                @if (Auth::user()->type != 'Admin')
                    <li class="nav-item">
                        <a href="/cart" type="button" class="btn btn-primary position-relative">
                            <img src="{{ asset('imgs/cart.svg') }}" alt="Carrito de compras" class="img-fluid">
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                @if (! Route::is('cart') && ! Route::is('checkout'))
                                    {{ session('cart_count', Auth::user()->products->count()) }}
                                @else
                                    {{ session('cart_count') }}
                                @endif
                            </span>
                        </a>
                    </li>
                @endif
            @endguest
        </ul>
        <ul class="navbar-nav dynamic-text-master">
            @auth
                <li class="nav-item dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        @if (Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" class="user-img" alt="User Image">
                        @else
                            {{ Auth::user()->name }}
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Log Out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        @if (Auth::user()->type != 'Admin')
                            <a class="dropdown-item" href="{{ route('user.edit') }}">Edit Profile</a>
                        @endif
                    </div>
                </li>
            @endauth
        </ul>
    </nav>
    <nav class="navbar navbar-expand-md navbar-dark menu-color" id="menu-master">
        @if (Auth::check())
            <button class="boton" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        @endif
        <button class="boton btn-block btn-comprar d-md-none" type="button" data-toggle="collapse" data-target="#navbarSupportedContentComprar" aria-controls="navbarSupportedContentComprar" aria-expanded="false" aria-label="Toggle navigation">Comprar</button>
        <div class="collapse navbar-collapse d-lg-none" id="navbarSupportedContentComprar">
            <ul class="navbar-nav mr-auto dynamic-text-master">
                <li class="nav-item">
                    <a class="nav-link dynamic-text-master" href="/products">Products</a>
                </li>
            </ul>
            @foreach($categories as $category)
                <ul class="navbar-nav mr-auto dynamic-text-master">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/products?cat{{ $category->id }}={{ $category->id }}">{{ $category->name }}</a>
                    </li>
                </ul>
            @endforeach
            @if (Auth::check() && (Auth::user()->type === 'PrivateCustomer' || Auth::user()->type === 'Admin'))
                <ul class="navbar-nav mr-auto dynamic-text-master">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/cigarrette_machines_models">Machine models</a>
                    </li>
                </ul>
            @endif
        </div>
    </nav>
    <nav class="navbar navbar-dark menu-color" id="menu-master2">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            @if (Auth::check() && Auth::user()->type === 'Admin')
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/cigarrette_machines_model/create">Create Machine Model</a>
                    </li>
                </ul>
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/addproduct">Add Product</a>
                    </li>
                </ul>
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/offers">Offers</a>
                    </li>
                </ul>
            @endif
            @if (Auth::check() && (Auth::user()->type === 'Admin'|| Auth::user()->type === 'PrivateCustomer'))
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/cigarrette_machines">Tobacco machines</a>
                    </li>
                </ul>
            @endif
            @if (Auth::check() && Auth::user())
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/orders">Orders</a>
                    </li>
                </ul>
            @endif
            @if (Auth::check() && (Auth::user()->type === 'Admin'))
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link dynamic-text-master" href="/products/sold">Sales</a>
                    </li>
                </ul>
            @endif
        </div>
    </nav>
    <style>
        .dynamic-text-master {
            font-size: calc(0.7vw + 0.5rem) !important; /* Tamaño de fuente responsivo */
        }
        .boton {
            background-color: transparent;
            border: transparent;
            color: #343a40;
        }
    </style>
    <div class="container">
        @yield('content')
    </div>

    <script>
        var currentUrl = window.location.href;
        if (!currentUrl.match(/\/cigarrette_machines\/\d+\/edit_products.*$/) && !currentUrl.match(/\/cigarrette_machines\/\d+\/order_products.*/)) {
            sessionStorage.removeItem('selectedProducts');
            sessionStorage.removeItem('productQuantities');
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
