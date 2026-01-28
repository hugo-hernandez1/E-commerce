@extends('layouts.master')
@section('title', 'Cigarrete Machines')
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
        font-size: clamp(5px, 1.2vw, 20px); /* Ajuste automático del tamaño de la fuente */

    }

    .custom-th{
        font-size: clamp(10px, 1.5vw, 32px); /* Ajuste automático del tamaño de la fuente */
        text-align: center;
    }

    .custom-Titulo{
        font-size: clamp(28px, 1.6vw, 32px); /* Ajuste automático del tamaño de la fuente */
    }

    .custom-buscador{
        font-size: 18px;
    }
    .table-responsive{
        border-radius: 20px !important;
    }
    @media (max-width: 768px) {
        .table-responsive {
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
<div class="col-2-xl col-2-md col-3">

            <form action="/cigarrette_machines" method="GET">
                <input class="custom-buscador form-control" type="text" name="name" placeholder="Buscar por usuario">
            </form>
    </div>
<div class="col-10-xl col-10-md col-9">
@else
<div class="col-auto">
@endif

<h2><span class="custom-Titulo badge bg-primary">Todas las máquinas</span></h2>
<div class="table-responsive">
    <table class="table-light table-hover table-striped  table-bordered">
            <tr>
                <th scope="col"  class="custom-th">Id</th>
                <th scope="col"  class="custom-th">Rent Date</th>
                <th scope="col"  class="custom-th">Model</th>
                @if (Auth::check() && Auth::user()->type === 'Admin')
                <th scope="col" class="custom-th">User</th>
                @endif
                
                <th colspan="4" scope="col" class="custom-th">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($machines as $machine)
                <tr>
                    <td class="custom-td">{{ $machine->id }}</td>
                    <td class="custom-td">{{ date('d/m/y', strtotime($machine->created_at)) }}</td>
                    <td class="custom-td"><a href="{{ route('CigarreteMachinesModel.show', $machine->model->id) }}">{{ $machine->model->name }}</a></td>
                    @if (Auth::check() && Auth::user()->type === 'Admin')
                        <td class="custom-td"><?php echo $machine->user->name ."<br>(" . $machine->user->email.")";?></td>
                    @elseif(Auth::check() && Auth::user()->type === 'PrivateCustomer')
                        <td>
                            <a href="{{ route('CigarreteMachine.OrderProducts', $machine->id) }}" class="custom-td mb-2 btn btn-success">Make order</a>
                        </td>
                    
                        <td>
                            <a href="{{ route('CigarreteMachine.EditProducts', $machine->id) }}" class="custom-td mb-2 btn btn-primary">Modify products</a>
                        </td>
                    @endif
                    <td>
                        <form action="/cigarrette_machines/{{ $machine->id }}" method="POST" onsubmit="return confirmDelete()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="custom-td mb-2 btn btn-danger">Cancel subscription</button>
                        </form>
                    </td>
                    <td>

                        <a type="button" class="custom-td mb-2 btn btn-info" href="/cigarrette_machines/{{ $machine->id }}/see_products">See products</a>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

        <!-- Mobile view -->
        @foreach ($machines as $machine)
            <div class="product-card card mb-3">
                <div class="row g-0">

                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">Id: {{ $machine->id }}</h5>
                            <p class="card-text"><strong>Rent Date:</strong>{{ date('d/m/y', strtotime($machine->created_at)) }}</p>
                            <p class="card-text"><strong>Model:</strong> <a href="{{ route('CigarreteMachinesModel.show', $machine->model->id) }}">{{ $machine->model->name }}</a></p>
                            @if (Auth::check() && Auth::user()->type === 'Admin')
                                <p class="card-text"><strong>User:</strong> <?php echo $machine->user->name ."<br>(" . $machine->user->email.")";?></p>
                            @elseif(Auth::check() && Auth::user()->type === 'PrivateCustomer')
                                <a href="{{ route('CigarreteMachine.OrderProducts', $machine->id) }}" class="mb-2 btn btn-success">Hacer Pedido</a>
                                <a href="{{ route('CigarreteMachine.EditProducts', $machine->id) }}" class="mb-2 btn btn-primary">Modificar Productos</a>
                            @endif
                            <form action="/cigarrette_machines/{{ $machine->id }}" method="POST" onsubmit="return confirmDelete()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class=" mb-2 btn btn-danger">Cancelar Suscripción</button>
                            </form>
                            <a type="button" class="mb-2 btn btn-info" href="/cigarrette_machines/{{ $machine->id }}/see_products">Ver Productos</a>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

<div class="pagination justify-content-left">
    {{ $machines->links() }}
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
