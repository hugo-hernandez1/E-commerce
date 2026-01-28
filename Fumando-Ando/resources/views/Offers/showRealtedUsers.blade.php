@extends('layouts.master')
@section('title', 'Relates Users')
@section('content')

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>

<br>

<style>
    .btn-modify {
        justify-content: center;
    }
    .custom-td {
        font-size: clamp(15px, 1.6vw, 32px); /* Ajuste automático del tamaño de la fuente */

    }

    .custom-th{
        font-size: clamp(15px, 1.6vw, 40px); /* Ajuste automático del tamaño de la fuente */
        text-align: center;
    }

    .custom-Titulo{
        font-size: 32px; /* Ajuste automático del tamaño de la fuente */
    }

    .custom-buscador{
        font-size: 18px;
    }

    .custom-table{
        /*background: #785616;*/
        border-radius: 10px;
        border-collapse: collapse; /* Hace que los bordes de la tabla colapsen en una línea continua */
    }

    .custom-td-color{
        /*color: #fffc*/
        border-right: 1px solid #000  !important; /* Agrega un borde derecho a las celdas de encabezado */
    }
    @media (max-width: 768px) {
        .table-responsive-lg {
            display: none;
        }
        .product-card {
            display: block;
        }
    }
    @media (min-width: 769px) {
        .product-card {
            display: none;
        }
    }
</style>
<div class="container">
<div class="row">



<div class="row justify-content-center">
@if (Auth::check() && Auth::user()->type === 'Admin')
<div class="col-2-xl col-2-md col-3 ">

            <form action="{{ route('Offers.getUsers', $offer->id) }}" method="GET">
                <input class="custom-buscador form-control" type="text" name="name" placeholder="Buscar por usuario">
            </form>
    </div>
<div class="col-10-xl  col-10-md col-9 ">
@else
<div class="col-auto">
@endif

<h2><span class="custom-Titulo badge bg-primary">All users</span></h2>
<div class="table-responsive-lg">
    <table class="table-light table-hover custom-table">
        <thead>
            <tr>
                <th scope="col "  class="custom-th custom-td-color">Name</th>
                <th scope="col"  class="custom-th  custom-td-color">Email</th>
                <th scope="col"  class="custom-th  custom-td-color">Phone</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user )
            <tr>
                <td class="custom-td custom-td-color">{{ $user->name }}</td>
                <td class="custom-td custom-td-color">{{ $user->email }}</td>
                <td class="custom-td custom-td-color">{{ $user->phone }}</td>
            </tr>
            
            @endforeach
            
        </tbody>
    </table>
</div>


@foreach ($users as $user )
            <div class="product-card card mb-3">
                <div class="row g-0">

                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">Name: {{ $user->name }}</h5>
                            <h5 class="card-title">Email: {{ $user->email }}</h5>
                            <h5 class="card-title">Phone: {{ $user->phone }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

<div class="pagination justify-content-left">
    {{ $users->links() }}
</div>
</div>
</div>
</div>
<script>
    window.onload = function() {
        var successMessage = "{{ session('success') }}";
        var errorMessage = "{{ session('error') }}";
        if (successMessage) {
            alert(successMessage);
            "{{ session()->forget('success') }}";
        }
        if (errorMessage) {
            alert(errorMessage);
            "{{ session()->forget('error') }}";
        }
    }

    function confirmDelete() {
        return confirm("¿Estás seguro de que quieres cancelar la suscripción?");
    }
</script>

@endsection
